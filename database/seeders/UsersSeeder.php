<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use \Illuminate\Support\Facades\DB;
class UsersSeeder extends Seeder
{
    public function run(): void
    {

        // Inserting admins

        DB::table('users')->insert([
            'first_name' => 'Tamer',
            'last_name' => 'Shrefa',
            'email' => 'tamrashryft@gmail.com',
            'password' => Hash::make('tamrashryft'),
            'role' => 'admin',
            'permissions_array' => json_encode([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20]),
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Admin',
            'last_name' => 'Two',
            'email' => 'adminTwo@gmail.com',
            'password' => Hash::make('adminTwo'),
            'role' => 'admin',
            'permissions_array' => json_encode([1, 2, 3, 4, 5, 6, 7, 8, 9, 10]),
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Admin',
            'last_name' => 'Three',
            'email' => 'adminThree@gmail.com',
            'password' => Hash::make('adminThree'),
            'role' => 'admin',
            'permissions_array' => json_encode([11, 12, 13, 14, 15]),
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);


        //----------------------------------------------------------------------------------


        // Inserting customers

        DB::table('users')->insert([
            'first_name' => 'Abd AlRahman',
            'last_name' => 'Attia',
            'email' => 'abdAlRahmanAttia@gmail.com',
            'password' => Hash::make('abdAlRahmanAttia'),
            'role' => 'customer',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Mohammad',
            'last_name' => 'Bozy',
            'email' => 'mohammadBozy@gmail.com',
            'password' => Hash::make('mohammadBozy'),
            'role' => 'customer',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Mohammad',
            'last_name' => 'Khalil',
            'email' => 'mohammadKhalil@gmail.com',
            'password' => Hash::make('mohammadKhalil'),
            'role' => 'customer',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Haneen',
            'last_name' => 'Skaf',
            'email' => 'haneenSkaf@gmail.com',
            'password' => Hash::make('haneenSkaf'),
            'role' => 'customer',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Rama',
            'last_name' => 'Abu Alaynin',
            'email' => 'ramaAbuAlaynin@gmail.com',
            'password' => Hash::make('ramaAbuAlaynin'),
            'role' => 'customer',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);

        //----------------------------------------------------------------------------------

        // Inserting delivery-drivers

        DB::table('users')->insert([
            'first_name' => 'Delivery',
            'last_name' => 'One',
            'email' => 'deliveryOne@gmail.com',
            'password' => Hash::make('deliveryOne'),
            'role' => 'delivery',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Delivery',
            'last_name' => 'Two',
            'email' => 'deliveryTwo@gmail.com',
            'password' => Hash::make('deliveryTwo'),
            'role' => 'delivery',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Delivery',
            'last_name' => 'Three',
            'email' => 'deliveryThree@gmail.com',
            'password' => Hash::make('deliveryThree'),
            'role' => 'delivery',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);

        //----------------------------------------------------------------------------------

        // Inserting Wallet-employees

        DB::table('users')->insert([
            'first_name' => 'Employee',
            'last_name' => 'One',
            'email' => 'employeeOne@gmail.com',
            'password' => Hash::make('employeeOne'),
            'role' => 'wallet_employee',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Employee',
            'last_name' => 'Two',
            'email' => 'employeeTwo@gmail.com',
            'password' => Hash::make('employeeTwo'),
            'role' => 'wallet_employee',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
        DB::table('users')->insert([
            'first_name' => 'Employee',
            'last_name' => 'Three',
            'email' => 'employeeThree@gmail.com',
            'password' => Hash::make('employeeThree'),
            'role' => 'wallet_employee',
            'created_at' => now()->addHours(3),
            'email_verified_at' => now()->addHours(3),
            'FSM_Token' => 'dpEqXTBPQ9Oiln5A_97tsy:APA91bEGm-C3nqNSVh_VT4ntGBfaFA8uAdFJMwhIaR7Ius--bNMTmKF2cgRgOnZYj_NNYmSwfvyzelZnsZotOxluA2i1F9ff37TDjZJDuKmUk0Ae_1ftWOA'
        ]);
    }
}
