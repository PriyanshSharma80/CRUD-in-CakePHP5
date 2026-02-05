<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Session Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $session_id
 * @property string|null $ip_address
 * @property string|null $browser
 * @property string|null $os
 * @property string|null $device
 * @property \Cake\I18n\DateTime|null $login_time
 * @property \Cake\I18n\DateTime|null $logout_time
 * @property \App\Model\Entity\User $user
 */
class Session extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'session_id' => true,
        'ip_address' => true,
        'browser' => true,
        'os' => true,
        'device' => true,
        'login_time' => true,
        'logout_time' => true,
        'user' => true,
    ];
}