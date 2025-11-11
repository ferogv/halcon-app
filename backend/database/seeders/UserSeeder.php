<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\User;
use App\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::where('name','Admin')->first();

        User::firstOrCreate(['email'=>'admin@halcon.local'],[
            'name'=>'Default Admin',
            'password'=>Hash::make('Password123!'),
            'role_id'=>$adminRole->id ?? null,
            'active'=>true
        ]);

        User::firstOrCreate(['email'=>'alice.sales@halcon.local'],[
            'name'=>'Alice Sales','password'=>Hash::make('Password123!'),
            'role_id'=>Role::where('name','Sales')->first()->id ?? null,'active'=>true
        ]);

        User::firstOrCreate(['email'=>'diana.route@halcon.local'],[
            'name'=>'Diana Route','password'=>Hash::make('Password123!'),
            'role_id'=>Role::where('name','Route')->first()->id ?? null,'active'=>true
        ]);
    }
}
