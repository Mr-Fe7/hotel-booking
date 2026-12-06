<?php
namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_login(): void
    {
        $this->post(route('register'), [])->assertSessionHasErrors(['login', 'name', 'phone', 'email', 'password']);
        $data = ['login'=>'user1', 'name'=>'Иван', 'phone'=>'123', 'email'=>'reader@example.test', 'password'=>'1'];
        $this->post(route('register'), $data)->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['login'=>'user1']);
        $this->post(route('register'), $data)->assertSessionHasErrors(['login', 'email']);
        $this->post(route('login'), ['login'=>'user1', 'password'=>'wrong'])->assertSessionHasErrors('login');
        $this->post(route('login'), ['login'=>'user1', 'password'=>'1'])->assertRedirect(route('home'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_customer_can_create_request(): void
    {
        $user = User::create(['login'=>'user1', 'name'=>'Иван', 'phone'=>'123', 'email'=>'reader@example.test', 'password'=>'1']);
        $item = Item::create(['title'=>'Пример', 'kind'=>'Тип', 'description'=>'Описание', 'price'=>100]);
        $this->actingAs($user)->get(route('home'))->assertOk()->assertSee('Пример');
        $this->get(route('items.order', $item))->assertOk()->assertSee('Пример');
        $this->post(route('items.store', $item), ['check_in'=>today()->subDay()->toDateString(), 'nights'=>0])->assertSessionHasErrors(['check_in', 'nights']);
        $this->post(route('items.store', $item), ['check_in'=>today()->toDateString(), 'nights'=>2])->assertRedirect(route('home'));
        $this->assertDatabaseHas('bookings', ['user_id'=>$user->id, 'item_id'=>$item->id]);
        $this->get(route('admin.index'))->assertForbidden();
    }

    public function test_admin_catalog_and_unfinished_actions(): void
    {
        $this->seed();
        $this->post(route('login'), ['login'=>'Admin', 'password'=>'Admin@Hotel'])->assertRedirect(route('home'));
        $item = Item::create(['title'=>'Пример', 'kind'=>'Тип', 'description'=>'Описание', 'price'=>100]);
        $this->get(route('admin.index'))->assertOk()->assertSee('Пример')->assertSee('изменение статусов пока не реализованы');
        $this->post('/admin/items', [])->assertNotFound();
        $this->delete('/admin/items/'.$item->id)->assertNotFound();
        $this->patch('/admin/records/1', ['status'=>'x'])->assertNotFound();
        $this->assertDatabaseHas('rooms', ['id'=>$item->id]);
    }
}
