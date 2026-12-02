<?php

namespace Tests\Feature;

use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Families\FamilyResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Sales\SaleResource;
use App\Filament\Resources\Sellers\SellerResource;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_cannot_view_any_resource(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $target = User::factory()->create(['role' => 'client']);

        $this->actingAs($client);

        $this->assertFalse(UserResource::canViewAny());
        $this->assertFalse(UserResource::canCreate());
        $this->assertFalse(UserResource::canEdit($target));
        $this->assertFalse(UserResource::canDelete($target));
        $this->assertFalse(UserResource::canDeleteAny());

        $this->assertFalse(CustomerResource::canViewAny());
        $this->assertFalse(FamilyResource::canViewAny());
        $this->assertFalse(ProductResource::canViewAny());
        $this->assertFalse(SaleResource::canViewAny());
        $this->assertFalse(SellerResource::canViewAny());

        $this->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_manage_users_completely(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create(['role' => 'client']);

        $this->actingAs($admin);

        $this->assertTrue(UserResource::canViewAny());
        $this->assertTrue(UserResource::canCreate());
        $this->assertTrue(UserResource::canEdit($target));
        $this->assertTrue(UserResource::canDelete($target));
        $this->assertTrue(UserResource::canDeleteAny());

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$admin, $target]);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Nuevo Usuario',
                'email' => 'nuevo@labet.test',
                'password' => 'secret123',
                'role' => 'seller',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'nuevo@labet.test',
            'role' => 'seller',
        ]);

        Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
            ->callAction('delete')
            ->assertHasNoActionErrors();

        $this->assertModelMissing($target);
    }

    public function test_seller_can_only_view_and_edit_own_profile(): void
    {
        $seller = User::factory()->create([
            'name' => 'Vendedor Original',
            'email' => 'vendedor@labet.test',
            'password' => Hash::make('old-password'),
            'role' => 'seller',
        ]);
        $otherUser = User::factory()->create([
            'name' => 'Otro Usuario',
            'email' => 'otro@labet.test',
            'role' => 'client',
        ]);

        $this->actingAs($seller);

        $this->assertTrue(UserResource::canViewAny());
        $this->assertTrue(UserResource::canView($seller));
        $this->assertTrue(UserResource::canView($otherUser));
        $this->assertFalse(UserResource::canCreate());
        $this->assertTrue(UserResource::canEdit($seller));
        $this->assertFalse(UserResource::canEdit($otherUser));
        $this->assertFalse(UserResource::canDelete($seller));
        $this->assertFalse(UserResource::canDelete($otherUser));
        $this->assertFalse(UserResource::canDeleteAny());

        $this->get('/admin/users/create')->assertForbidden();
        $this->get('/admin/users/' . $otherUser->getRouteKey() . '/edit')->assertForbidden();

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$seller, $otherUser])
            ->assertActionHidden('create')
            ->assertTableActionVisible('edit', $seller)
            ->assertTableActionHidden('edit', $otherUser)
            ->assertTableActionHidden('delete', $seller);

        Livewire::test(EditUser::class, ['record' => $seller->getRouteKey()])
            ->assertActionHidden('delete')
            ->fillForm([
                'name' => 'Vendedor Editado',
                'password' => '',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $seller->refresh();
        $this->assertSame('Vendedor Editado', $seller->name);
        $this->assertSame('seller', $seller->role);
        $this->assertTrue(Hash::check('old-password', $seller->password));
    }
}
