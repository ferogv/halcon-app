<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $names = ['Admin','Sales','Purchasing','Warehouse','Route'];
        foreach ($names as $n) Role::firstOrCreate(['name'=>$n]);
    }
}
