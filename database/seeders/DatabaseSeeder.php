<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin$2024'
        ]);

        User::factory()->create([
            'name' => 'administrador',
            'email' => 'admon@gmail.com',
            'password' => 'admin$2025'
        ]);

         // Crear roles
            $admin = Role::create(['name' => 'admin',
                                    'guard_name'=>'web'
                                    ]);
            $user = Role::create(['name' => 'user',
                                'guard_name'=>'web']);

            // Crear permisos
            Permission::create(['name' => 'mo-productos',
                                'guard_name'=>'web'
                                ]);
            Permission::create(['name' => 'crear-productos',
                                'guard_name'=>'web'
                                    ]);

            Permission::create(['name' => 'editar-productos',
                                'guard_name'=>'web'
                                    ]);
            Permission::create(['name' => 'eliminar-productos',
                                'guard_name'=>'web'
                                    ]);
           

            // Asignar roles a un usuario
            $user = User::find(1);
            $user->assignRole('admin');

            
            
            $role = Role::findByName('admin');
            $role->syncPermissions(['mo-productos', 
                                    'crear-productos',
                                    'editar-productos',
                                    'eliminar-productos'
                                ]);


    }
}
