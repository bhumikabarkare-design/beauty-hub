<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * @return void
     */
    public function run()
    {
        //
        $obj=new Admin();
        $obj->name='Bhumika';
        $obj->email='bhumika@gmail.com';
        $obj->password=Hash::make('bhumika123');
        $obj->save();
    }
}
