<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class CustomerType extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected static function booted()
    {
        static::saved(function ($type) {
            $old = $type->getOriginal('type_name');

            // Name change hole purono permission er name update, nahole notun toiri
            if ($old && $old !== $type->type_name) {
                Permission::where('name', $old)
                    ->where('guard_name', 'web')
                    ->update(['name' => $type->type_name]);
            }

            Permission::firstOrCreate([
                'name'       => $type->type_name,
                'guard_name' => 'web',
            ]);

            app(PermissionRegistrar::class)->forgetCachedPermissions();
        });

        static::deleted(function ($type) {
            Permission::where('name', $type->type_name)
                ->where('guard_name', 'web')
                ->delete();

            app(PermissionRegistrar::class)->forgetCachedPermissions();
        });
    }
}