<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
        <h2 class="font-semibold text-xl text-ink">Deals Pipeline</h2>
        <a href="{{ route('deals.index') }}" class="text-sm text-primary">View as table</a>
    </div>
</x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div id="kanban-board" class="flex md:grid md:grid-cols-5 gap-4 overflow-x-auto pb-4 snap-x snap-mandatory md:overflow-visible">
            @foreach ($stages as $stage)
<div class="bg-gray-100/60 rounded-xl p-3 kanban-column shrink-0 w-[85vw] sm:w-72 md:w-auto snap-start" data-stage="{{ $stage }}">
    <div class="flex justify-between items-center mb-3 px-1">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full" style="background-color: var(--stage-{{ $stage }})"></span>
            <h3 class="font-display font-semibold text-xs uppercase tracking-wide text-ink/70">{{ $stage }}</h3>
        </div>
        <span class="text-xs font-mono bg-white px-2 py-0.5 rounded-full text-slate border border-gray-200">
            {{ $deals->get($stage, collect())->count() }}
        </span>
    </div>

    <div class="space-y-2 min-h-[200px] kanban-dropzone" data-stage="{{ $stage }}">
        @foreach ($deals->get($stage, collect()) as $deal)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 cursor-move kanban-card hover:shadow-md transition"
                 draggable="true"
                 data-deal-id="{{ $deal->id }}">
                <a href="{{ route('deals.show', $deal) }}" class="font-medium text-sm text-ink hover:text-primary block">
                    {{ $deal->title }}
                </a>
                <p class="text-xs text-slate mt-1">{{ $deal->customer->name }}</p>
                <p class="font-mono text-sm font-semibold mt-2 text-ink">${{ number_format($deal->value, 0) }}</p>
            </div>
        @endforeach
    </div>
</div>
            @endforeach
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.kanban-card');
            const dropzones = document.querySelectorAll('.kanban-dropzone');

            let draggedCard = null;

            cards.forEach(card => {
                card.addEventListener('dragstart', () => {
                    draggedCard = card;
                    card.classList.add('opacity-50');
                });
                card.addEventListener('dragend', () => {
                    card.classList.remove('opacity-50');
                    draggedCard = null;
                });
            });

            dropzones.forEach(zone => {
                zone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    zone.classList.add('bg-blue-50');
                });

                zone.addEventListener('dragleave', () => {
                    zone.classList.remove('bg-blue-50');
                });

                zone.addEventListener('drop', async (e) => {
                    e.preventDefault();
                    zone.classList.remove('bg-blue-50');

                    if (!draggedCard) return;

                    const dealId = draggedCard.dataset.dealId;
                    const newStage = zone.dataset.stage;

                    zone.appendChild(draggedCard);

                    try {
            const response = await fetch(`/deals/${dealId}/stage`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ stage: newStage }),
            });

            if (!response.ok) {
                const text = await response.text();
                console.error('Stage update failed:', response.status, text);
                alert(`Could not update deal stage (HTTP ${response.status}). Check console for details.`);
                return;
            }
        } catch (err) {
            console.error(err);
            alert('Network error updating deal stage.');
        }     });
                    });
                });
    </script>
    @endpush
</x-app-layout>
