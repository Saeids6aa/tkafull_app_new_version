<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(

            [
                'name'      => 'عبد الرحمن السرسك',
                'phone'     => '0599800000',
                'id_number' => '402929830',
                'role'      => 'super_admin',
                'password'  => Hash::make('123456'), // كلمة السر الافتراضية
                'image'     => '1770789799.jpeg', // أو ضع صورة افتراضية لو عندك
            ],
                      [
                'name'      => 'Atya N',
                'phone'     => '0568991221',
                'id_number' => '123456789',
                'role'      => 'super_admin',
                'password'  => Hash::make('123456'), // كلمة السر الافتراضية
                'image'     => '1776185548.png', // أو ضع صورة افتراضية لو عندك
            ]
        );    }
}
