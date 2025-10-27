<?php

use yii\db\Migration;

class m251022_183145_rbac_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
          $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull()->unique(),
            'email' => $this->string()->notNull()->unique(),
            'password_hash' => $this->string()->notNull(),
            'auth_key' => $this->string(32),
            'status' => $this->smallInteger()->defaultValue(10),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createTable('{{%roles}}', [
            'role_id' => $this->primaryKey(),
            'role_name' => $this->string(100)->notNull()->unique(),
            'description' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            // 'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('{{%permissions}}', [
            'permission_id' => $this->primaryKey(),
            'permission_name' => $this->string(100)->notNull()->unique(),
            'description' => $this->text(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            // 'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('{{%user_roles}}', [
            'user_id' => $this->integer()->notNull(),
            'role_id' => $this->integer()->notNull(),
            'assigned_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'PRIMARY KEY (user_id, role_id)',
        ]);
        $this->addForeignKey('fk_user_roles_user', '{{%user_roles}}', 'user_id', '{{%users}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_user_roles_role', '{{%user_roles}}', 'role_id', '{{%roles}}', 'role_id', 'CASCADE', 'CASCADE');

        $this->createTable('{{%role_permissions}}', [
            'role_id' => $this->integer()->notNull(),
            'permission_id' => $this->integer()->notNull(),
            'assigned_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'PRIMARY KEY (role_id, permission_id)',
        ]);
        $this->addForeignKey('fk_role_permissions_role', '{{%role_permissions}}', 'role_id', '{{%roles}}', 'role_id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_role_permissions_permission', '{{%role_permissions}}', 'permission_id', '{{%permissions}}', 'permission_id', 'CASCADE', 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropForeignKey('fk_role_permissions_permission', '{{%role_permissions}}');
        $this->dropForeignKey('fk_role_permissions_role', '{{%role_permissions}}');
        $this->dropTable('{{%role_permissions}}');

        $this->dropForeignKey('fk_user_roles_role', '{{%user_roles}}');
        $this->dropForeignKey('fk_user_roles_user', '{{%user_roles}}');
        $this->dropTable('{{%user_roles}}');

        $this->dropTable('{{%permissions}}');
        $this->dropTable('{{%roles}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251022_183145_rbac_table cannot be reverted.\n";

        return false;
    }
    */
}
