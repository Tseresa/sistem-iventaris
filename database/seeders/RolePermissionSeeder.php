<?php

namespace Database\Seeders;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        //
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        \DB::table('role_has_permissions')->truncate();
        \DB::table('model_has_roles')->truncate();
        \DB::table('model_has_permissions')->truncate();
        \Spatie\Permission\Models\Permission::truncate();
        \Spatie\Permission\Models\Role::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');
        //
        $permissions = [
            'kategori.lihat',
            'kategori.tambah',
            'kategori.edit',
            'kategori.hapus',
            //
            'barang.lihat',
            'barang.tambah',
            'barang.edit',
            'barang.hapus',
            //
            'supplier.lihat',
            'supplier.tambah',
            'supplier.edit',
            'supplier.hapus',
            //
            'transaksi.lihat',
            'transaksi.tambah',
            'transaksi.hapus',
        ];
        //
        foreach($permissions as $permission){
            permission::create(['name'=> $permission]);
        }
        // permission role admin
        $admin = Role::create(['name'=>'admin']);
        $admin->givePermissionTo(permission::all());
        // permission role manager
        $manager = Role::create(['name'=>'manager']);
        $manager->givePermissionTo([
            'kategori.lihat','kategori.tambah','kategori.edit',
            'barang.lihat', 'barang.tambah','barang.edit',
            'supplier.lihat','supplier.tambah','supplier.edit',
            'transaksi.lihat','transaksi.tambah'
        ]);
        // permission role staff
        $staff = Role::create(['name'=>'staff']);
        $staff->givePermissionTo([
            'kategori.lihat',
            'barang.lihat',
            'supplier',
            'transaksi.lihat',
            'transaksi.tambah'
        ]);
        //
        $useradmin = user::create([
            'name'=> 'admin',
            'email'=> 'admin@iventaris.com',
            'password'=> bcrypt('password')
        ]);
        $useradmin->assignRole('admin');
        //
        $usermanager = user::create([
            'name'=>'manager',
            'email'=>'manager@iventaris.com',
            'password'=>bcrypt('password')
        ]);
        $usermanager->assignRole('manager');
        //
        $userstaff = user::create([
            'name'=>'staff',
            'email'=>'staff@iventaris.com',
            'password'=>bcrypt('password')
        ]);
        $userstaff->assginRole('staff');

    }
}
