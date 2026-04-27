<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">{{ $test->track?->title }}</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ $test->title }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ ucfirst($test->difficulty) }} • {{ $test->duration_minutes }} minutes • Passing {{ $test->passing_score }}%</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('preparation.tests.submit', $test) }}" class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                @csrf

                <div class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">
                    {{ $test->instructions }}
                </div>

                <div class="mt-6 space-y-6">
                    @foreach ($test->questions as $question)
                        <section class="rounded-2xl border border-slate-200 p-5">
                            <h3 class="text-lg font-semibold text-slate-900">{{ $loop->iteration }}. {{ $question->question }}</h3>

                            <div class="mt-4 grid gap-3">
                                @foreach ($question->options ?? [] as $option)
                                    <label class="flex items-start gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" class="mt-1 border-slate-300 text-orange-500 focus:ring-orange-500">
                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>

                <div class="mt-6">
                    <x-primary-button>Submit test</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
