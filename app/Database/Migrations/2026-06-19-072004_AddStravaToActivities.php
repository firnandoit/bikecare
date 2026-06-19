<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStravaToActivities extends Migration
{
    public function up()
    {
        $this->forge->addColumn('activities', [
            'strava_activity_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'unique'     => true,
                'after'      => 'bike_id'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('activities', 'strava_activity_id');
    }
}
