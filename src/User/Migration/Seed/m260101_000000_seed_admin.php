<?php

/*
 * This file is part of the 2amigos/yii2-usuario project.
 *
 * (c) 2amigOS! <http://2amigos.us/>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Da\User\Migration\Seed;

use Yii;
use yii\db\Migration;
use yii\db\Query;
use yii\di\Instance;
use yii\rbac\ManagerInterface;

/**
 * Creates the role "admin" and the first administrator. Does nothing if there are users already.
 */
class m260101_000000_seed_admin extends Migration
{
    public function safeUp()
    {
        if ((new Query())->from('{{%user}}')->exists($this->db)) {
            echo "    > the user table is not empty, no administrator created.\n";
            return true;
        }

        $username = getenv('USER_ADMIN_USERNAME') ?: 'admin';
        $email = getenv('USER_ADMIN_EMAIL') ?: 'admin@example.com';
        $password = getenv('USER_ADMIN_PASSWORD') ?: null;
        $generated = $password === null;
        if ($generated) {
            $password = Yii::$app->security->generateRandomString(16);
        }
        $now = time();

        $this->insert('{{%user}}', [
            'username' => $username,
            'email' => $email,
            'password_hash' => Yii::$app->security->generatePasswordHash($password),
            'auth_key' => Yii::$app->security->generateRandomString(),
            'confirmed_at' => $now,
            'password_changed_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $userId = (new Query())->select('id')->from('{{%user}}')->where(['username' => $username])->scalar($this->db);
        $this->insert('{{%profile}}', ['user_id' => $userId]);

        /** @var ManagerInterface $auth */
        $auth = Instance::ensure('authManager', ManagerInterface::class);
        $role = $auth->getRole('admin');
        if ($role === null) {
            $role = $auth->createRole('admin');
            $role->description = 'Administrator';
            $auth->add($role);
        }
        $auth->assign($role, $userId);

        echo "    > administrator created: $username <$email>\n";
        if ($generated) {
            echo "    > password (shown only once): $password\n";
        }

        return true;
    }

    public function safeDown()
    {
        echo "    > the administrator is kept, delete the account manually if needed.\n";

        return true;
    }
}
