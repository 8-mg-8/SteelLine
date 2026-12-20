<?php

use App\Models\Status;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Мои заявки')] class extends Component {
    #[Computed]
    public function repairs()
    {
        return Auth::user()
            ->repairs()
            ->with(['status', 'updatedBy'])
            ->latest()
            ->get();
    }

    public function cancel(int $repairId): void
    {
        $repair = Auth::user()->repairs()->with('status')->findOrFail($repairId);

        abort_if($repair->status->title !== Status::NEW, 403, 'Можно отозвать только новую заявку.');

        $repair->delete();
        unset($this->repairs);

        session()->flash('success', 'Заявка №' . $repairId . ' отозвана.');
    }
};
?>

<section class="mx-auto w-full max-w-2xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1">Мои заявки</flux:heading>

        <flux:button :href="route('repairs.create')" variant="primary" icon="plus" wire:navigate>
            Подать заявку
        </flux:button>
    </div>

    @if (session('success'))
        <flux:callout variant="success" icon="check-circle" class="mb-6">
            {{ session('success') }}
        </flux:callout>
    @endif

    @if ($this->repairs->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
            <flux:heading level="2" class="mb-1">Заявок пока нет</flux:heading>
            <flux:text>Нажмите «Подать заявку», чтобы сообщить о неисправности оборудования.</flux:text>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($this->repairs as $repair)
                <x-repair-card :$repair :key="$repair->id">
                    @if ($repair->status->title === App\Models\Status::NEW)
                        <x-slot:actions>
                            <div class="mt-4 flex justify-end border-t border-zinc-200 pt-3 dark:border-zinc-700">
                                <flux:button
                                    wire:click="cancel({{ $repair->id }})"
                                    wire:confirm="Вы уверены, что хотите отозвать заявку?"
                                    size="sm"
                                    variant="danger"
                                >
                                    Отозвать
                                </flux:button>
                            </div>
                        </x-slot:actions>
                    @endif
                </x-repair-card>
            @endforeach
        </div>
    @endif
</section>
