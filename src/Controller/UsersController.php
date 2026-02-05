<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\I18n\DateTime;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 * @property \App\Model\Table\SessionsTable $Sessions
 */
class UsersController extends AppController
{
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'register']);
    }

    /**
     * Register method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function register()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['role'] = 'User'; // Force role to User
            $data['status'] = true;
            
            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Registration successful. Please login.'));
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error(__('Registration failed. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Login method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function login()
    {
        $result = $this->Authentication->getResult();
        if ($result->isValid()) {
            $user = $this->Authentication->getIdentity();
            $userData = $user->getOriginalData();
            
            // Check user status
            if (!$userData->status) {
                $this->Authentication->logout();
                $this->Flash->error(__('Your account is inactive. Please contact administrator.'));
                return;
            }

            // Track login session
            $this->trackLogin($userData->id);
            
            // Redirect based on role
            if ($userData->role === 'Admin') {
                return $this->redirect(['controller' => 'Admin', 'action' => 'dashboard']);
            } else {
                return $this->redirect(['controller' => 'Users', 'action' => 'dashboard']);
            }
        }

        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error(__('Invalid email or password'));
        }
    }

    /**
     * Dashboard method for users
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function dashboard()
    {
        $user = $this->Authentication->getIdentity();
        $userData = $user->getOriginalData();
        
        // Get last session
        $lastSession = $this->getTableLocator()->get('Sessions')
            ->find()
            ->where(['user_id' => $userData->id])
            ->order(['login_time' => 'DESC'])
            ->first();
            
        $this->set(compact('userData', 'lastSession'));
    }

    /**
     * Logout method
     *
     * @return \Cake\Http\Response|null|void Redirects to login
     */
    public function logout()
    {
        $user = $this->Authentication->getIdentity();
        if ($user) {
            $userData = $user->getOriginalData();
            $this->trackLogout($userData->id);
        }
        
        $this->Authentication->logout();
        $this->Flash->success(__('You have been logged out.'));
        return $this->redirect(['action' => 'login']);
    }

    /**
     * Profile method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function profile()
    {
        $user = $this->Authentication->getIdentity();
        $userData = $user->getOriginalData();
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            // Don't allow role change
            unset($data['role']);
            
            $userEntity = $this->Users->get($userData->id);
            $userEntity = $this->Users->patchEntity($userEntity, $data);
            if ($this->Users->save($userEntity)) {
                $this->Flash->success(__('Profile updated successfully.'));
                return $this->redirect(['action' => 'profile']);
            }
            $this->Flash->error(__('Profile could not be updated. Please, try again.'));
        }
        
        $this->set('user', $userData);
    }

    /**
     * Track user login
     */
    private function trackLogin($userId)
    {
        $request = $this->request;
        $userAgent = $request->getHeaderLine('User-Agent');
        
        // Parse user agent for browser and OS
        $browser = $this->getBrowser($userAgent);
        $os = $this->getOS($userAgent);
        $device = $this->getDevice($userAgent);
        
        $session = $this->getTableLocator()->get('Sessions')->newEmptyEntity();
        $session->user_id = $userId;
        $session->session_id = session_id();
        $session->ip_address = $request->clientIp();
        $session->browser = $browser;
        $session->os = $os;
        $session->device = $device;
        $session->login_time = DateTime::now();
        
        $this->getTableLocator()->get('Sessions')->save($session);
    }

    /**
     * Track user logout
     */
    private function trackLogout($userId)
    {
        $session = $this->getTableLocator()->get('Sessions')
            ->find()
            ->where([
                'user_id' => $userId,
                'logout_time IS' => null
            ])
            ->order(['login_time' => 'DESC'])
            ->first();
            
        if ($session) {
            $session->logout_time = DateTime::now();
            $this->getTableLocator()->get('Sessions')->save($session);
        }
    }

    /**
     * Simple browser detection
     */
    private function getBrowser($userAgent)
    {
        if (preg_match('/Firefox/i', $userAgent)) return 'Firefox';
        if (preg_match('/Chrome/i', $userAgent)) return 'Chrome';
        if (preg_match('/Safari/i', $userAgent)) return 'Safari';
        if (preg_match('/Edge/i', $userAgent)) return 'Edge';
        if (preg_match('/Opera/i', $userAgent)) return 'Opera';
        return 'Unknown';
    }

    /**
     * Simple OS detection
     */
    private function getOS($userAgent)
    {
        if (preg_match('/Windows/i', $userAgent)) return 'Windows';
        if (preg_match('/Mac/i', $userAgent)) return 'MacOS';
        if (preg_match('/Linux/i', $userAgent)) return 'Linux';
        if (preg_match('/Android/i', $userAgent)) return 'Android';
        if (preg_match('/iOS/i', $userAgent)) return 'iOS';
        return 'Unknown';
    }

    /**
     * Simple device detection
     */
    private function getDevice($userAgent)
    {
        if (preg_match('/Mobile|Android|iPhone|iPad/i', $userAgent)) {
            return 'Mobile';
        }
        return 'Desktop';
    }
}