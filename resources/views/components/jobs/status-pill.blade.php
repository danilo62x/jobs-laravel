@props([
    'kind' => 'job',     {{-- job | stage --}}
    'status' => '',      {{-- Alpine JS expression resolving to the raw value (e.g. 'job.status') --}}
])
{{--
  Status pill (mirrors jobs/react StatusPill). `status` is an Alpine expression
  evaluated at runtime. For jobs: colored dot badge by publication status. For
  stages: a gray pill with the stage's accent color dot (via jbHelpers.getStage).
  Class maps below keep every variant in the Tailwind build.
--}}
@if ($kind === 'job')
    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
        :class="{
            'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': ({!! $status !!}) === 'aberta',
            'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': ({!! $status !!}) === 'pausada',
            'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300': ({!! $status !!}) === 'encerrada',
        }">
        <span class="h-1.5 w-1.5 rounded-full"
            :class="{
                'bg-success-500': ({!! $status !!}) === 'aberta',
                'bg-warning-500': ({!! $status !!}) === 'pausada',
                'bg-gray-400': ({!! $status !!}) === 'encerrada',
            }"></span>
        <span x-text="$t('jobs.statuses.' + ({!! $status !!}))"></span>
    </span>
@else
    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <span class="h-1.5 w-1.5 rounded-full" :style="`background-color: ${window.jbHelpers.getStage({!! $status !!})?.color}`"></span>
        <span x-text="$t('stages.' + ({!! $status !!}))"></span>
    </span>
@endif
