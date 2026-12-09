<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContentTables extends Migration
{
    private function id(): array
    {
        return ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true];
    }

    public function up()
    {
        $opt = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4'];

        $this->forge->addField([
            'id'   => $this->id(),
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 120],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('categories', true, $opt);

        $this->forge->addField([
            'id'           => $this->id(),
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 220],
            'excerpt'      => ['type' => 'TEXT', 'null' => true],
            'content'      => ['type' => 'LONGTEXT', 'null' => true],
            'category_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'draft'],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'author_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'trashed_at'   => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('status');
        $this->forge->createTable('posts', true, $opt);

        $this->forge->addField([
            'id'           => $this->id(),
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 220],
            'content'      => ['type' => 'LONGTEXT', 'null' => true],
            'parent_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'template'     => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'default'],
            'sort_order'   => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'draft'],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'author_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'trashed_at'   => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('status');
        $this->forge->createTable('pages', true, $opt);
    }

    public function down()
    {
        $this->forge->dropTable('pages', true);
        $this->forge->dropTable('posts', true);
        $this->forge->dropTable('categories', true);
    }
}
