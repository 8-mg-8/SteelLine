<?php

use App\Models\Repair;
use App\Models\Status;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed();
    $this->admin = User::where('login', 'administrator')->first();
    $this->user = User::factory()->create(['login' => 'ivan']);
});

function makeRepair(User $user, array $attributes = []): Repair
{
    return $user->repairs()->create([
        'workshop' => Repair::WORKSHOPS[0],
        'equipment' => Repair::EQUIPMENT[0],
        'inventory' => '004512',
        'priority' => Repair::PRIORITIES[0],
        'date' => now()->addDay(),
        'description' => 'Течь в системе охлаждения',
        'status_id' => Status::where('title', Status::NEW)->value('id'),
        ...$attributes,
    ]);
}

test('разграничение доступа', function () {
    $this->get('/repairs')->assertRedirect('/login');
    $this->get('/admin/repairs')->assertRedirect('/login');
    $this->actingAs($this->user)->get('/admin/repairs')->assertForbidden();
    $this->actingAs($this->admin)->get('/repairs')->assertForbidden();
    $this->actingAs($this->admin)->get('/repairs/create')->assertForbidden();
});

test('отклонить заявку можно только с причиной, сотрудник её видит', function () {
    $repair = makeRepair($this->user);
    $rejected = Status::where('title', Status::REJECTED)->value('id');

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $rejected)
        ->call('save', $repair->id)
        ->assertHasErrors("comments.{$repair->id}");
    expect($repair->fresh()->status->title)->toBe('новая');

    Livewire::actingAs($this->admin)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $rejected)
        ->set("comments.{$repair->id}", 'Оборудование списано')
        ->call('save', $repair->id)
        ->assertHasNoErrors();
    expect($repair->fresh()->status->title)->toBe('отклонена');

    $this->actingAs($this->user)->get('/repairs')
        ->assertSee(['отклонена', 'Комментарий механика', 'Оборудование списано']);
});

test('статусы соответствуют ТЗ', function () {
    expect(Status::pluck('title')->all())
        ->toBe(['новая', 'в работе', 'выполнена', 'отклонена']);
});

test('главная ведёт на вход, страницы входа и регистрации открываются', function () {
    $this->get('/')->assertRedirect('/login');
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
});

test('создание заявки: проверка данных и статус «новая»', function () {
    Livewire::actingAs($this->user)->test('pages::repairs.create')
        ->set('priority', 'неизвестный')
        ->call('save')
        ->assertHasErrors(['workshop', 'equipment', 'inventory', 'priority', 'date', 'description']);

    Livewire::actingAs($this->user)->test('pages::repairs.create')
        ->set('workshop', Repair::WORKSHOPS[0])
        ->set('equipment', Repair::EQUIPMENT[0])
        ->set('inventory', '123456')
        ->set('priority', Repair::PRIORITIES[0])
        ->set('date', now()->addDays(2)->toDateString())
        ->set('description', 'Посторонний шум при работе редуктора')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect('/repairs');

    $repair = Repair::where('inventory', '123456')->first();
    expect($repair)->not->toBeNull()
        ->and($repair->user_id)->toBe($this->user->id)
        ->and($repair->status->title)->toBe('новая');
});


test('сотрудник видит только свои заявки', function () {
    $otherUser = User::factory()->create(['login' => 'petr']);
    makeRepair($this->user, ['inventory' => '111111']);
    makeRepair($otherUser, ['inventory' => '222222']);

    $this->actingAs($this->user)->get('/repairs')
        ->assertOk()
        ->assertSee('111111')
        ->assertDontSee('222222');
});

test('сотрудник не может вызвать сохранение статуса', function () {
    $repair = makeRepair($this->user);
    $inWork = Status::where('title', Status::IN_WORK)->value('id');

    Livewire::actingAs($this->user)->test('pages::admin.repairs')
        ->set("statusIds.{$repair->id}", $inWork)
        ->call('save', $repair->id)
        ->assertForbidden();

    expect($repair->fresh()->status->title)->toBe('новая');
});
