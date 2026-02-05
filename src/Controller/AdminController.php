<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\I18n\DateTime;
use Cake\ORM\TableRegistry;

/**
 * Admin Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 * @property \App\Model\Table\SessionsTable $Sessions
 */
class AdminController extends AppController
{
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        
        // Check if user is authenticated and is admin
        $user = $this->Authentication->getIdentity();
        if (!$user || $user->getOriginalData()->role !== 'Admin') {
            $this->Flash->error(__('Access denied. Admin access required.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }
    }

    /**
     * Dashboard method for admin
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function dashboard()
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $sessionsTable = TableRegistry::getTableLocator()->get('Sessions');
        
        // Get only users (not admin)
        $users = $usersTable->find()
            ->where(['role' => 'User'])
            ->order(['created' => 'DESC'])
            ->all();
            
        // Get recent sessions
        $recentSessions = $sessionsTable->find()
            ->contain(['Users'])
            ->where(['Users.role' => 'User'])
            ->order(['Sessions.login_time' => 'DESC'])
            ->limit(10)
            ->all();
            
        $this->set(compact('users', 'recentSessions'));
    }

    /**
     * Index method - list all users
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        
        $users = $usersTable->find()
            ->where(['role' => 'User'])
            ->order(['created' => 'DESC']);
            
        $this->set('users', $this->paginate($users));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $user = $usersTable->get($id, contain: ['Sessions']);
        
        if ($user->role === 'Admin') {
            $this->Flash->error(__('Admin details cannot be viewed.'));
            return $this->redirect(['action' => 'index']);
        }
        
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $user = $usersTable->newEmptyEntity();
        
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['role'] = 'User'; // Force role to User
            
            $user = $usersTable->patchEntity($user, $data);
            if ($usersTable->save($user)) {
                $this->Flash->success(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        
        $this->set(compact('user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $user = $usersTable->get($id);
        
        if ($user->role === 'Admin') {
            $this->Flash->error(__('Admin account cannot be edited.'));
            return $this->redirect(['action' => 'index']);
        }
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            // Don't allow role change
            unset($data['role']);
            
            $user = $usersTable->patchEntity($user, $data);
            if ($usersTable->save($user)) {
                $this->Flash->success(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $user = $usersTable->get($id);
        
        if ($user->role === 'Admin') {
            $this->Flash->error(__('Admin account cannot be deleted.'));
            return $this->redirect(['action' => 'index']);
        }
        
        if ($usersTable->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }
        
        return $this->redirect(['action' => 'index']);
    }

    /**
     * Change user status
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     */
    public function changeStatus($id = null)
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $user = $usersTable->get($id);
        
        if ($user->role === 'Admin') {
            $this->Flash->error(__('Admin status cannot be changed.'));
            return $this->redirect(['action' => 'index']);
        }
        
        $user->status = !$user->status;
        
                if ($usersTable->save($user)) {
            $status = $user->status ? 'activated' : 'deactivated';
            $this->Flash->success(__('User has been {0}.', $status));
        } else {
            $this->Flash->error(__('Status could not be changed. Please, try again.'));
        }
        
        return $this->redirect(['action' => 'index']);
    }

    /**
     * Change user password
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     */
    public function changePassword($id = null)
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $user = $usersTable->get($id);
        
        if ($user->role === 'Admin') {
            $this->Flash->error(__('Admin password cannot be changed here.'));
            return $this->redirect(['action' => 'index']);
        }
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            
            if ($data['password'] === $data['confirm_password']) {
                $user->password = $data['password'];
                
        if ($usersTable->save($user)) {
                    $this->Flash->success(__('Password has been changed.'));
                    return $this->redirect(['action' => 'index']);
                }
            } else {
                $this->Flash->error(__('Passwords do not match.'));
            }
            
            $this->Flash->error(__('Password could not be changed. Please, try again.'));
        }
        
        $this->set(compact('user'));
    }

    /**
     * View user sessions
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function sessions($id = null)
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $sessionsTable = TableRegistry::getTableLocator()->get('Sessions');
        
        $user = $usersTable->get($id);
        
        if ($user->role === 'Admin') {
            $this->Flash->error(__('Admin sessions cannot be viewed.'));
            return $this->redirect(['action' => 'index']);
        }
        
        $sessions = $sessionsTable->find()
            ->where(['user_id' => $id])
            ->order(['login_time' => 'DESC'])
            ->all();
            
        $this->set(compact('user', 'sessions'));
    }
}