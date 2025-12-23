<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // ❌ BỎ truncate để khỏi lỗi foreign key
        // DB::table('departments')->truncate();

        // Nếu bảng đã có dữ liệu rồi thì thôi, không insert lại nữa
        if (DB::table('departments')->count() > 0) {
            return;
        }

        DB::table('departments')->insert([
            ['name' => 'Tim mạch',     'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Nội tổng quát','created_at' => $now, 'updated_at' => $now],
            ['name' => 'Nhi khoa',     'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sản phụ khoa', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Da liễu',      'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Cơ xương khớp','created_at' => $now, 'updated_at' => $now],
            ['name' => 'Tai mũi họng', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Thần kinh',    'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
