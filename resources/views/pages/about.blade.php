<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-muted" x-text="$t('about.subtitle')"></p>
        </div>

        <div class="surface-card mt-12 rounded-2xl border p-8">
            <h2 class="text-xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
            <p class="mt-3 text-muted" x-text="$t('about.missionBody')"></p>
        </div>

        <div class="mt-12">
            <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ([['shield-check', 'transparency'], ['zap', 'speed'], ['users', 'diversity']] as $value)
                    <div class="surface-card rounded-2xl border p-6 text-center">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $value[0] }}" :size="26" />
                        </span>
                        <h3 class="mt-4 text-lg font-semibold text-heading" x-text="$t('about.values.{{ $value[1] }}')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('about.values.{{ $value[1] }}Desc')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout.marketing>
