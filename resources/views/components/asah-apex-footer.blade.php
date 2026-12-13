@props([
    'variant' => 'member',
])

@if ($variant === 'filament')
    <footer class="fi-asah-apex-footer" style="margin: 0 1.5rem 1.5rem; border-top: 1px solid var(--gray-200, #e5e7eb); padding: 1rem 0; text-align: center; font-size: .75rem; line-height: 1.35rem; color: var(--gray-500, #6b7280);">
        <span style="font-weight: 700; color: var(--primary-600, #d97706);">Asah Apex</span>
        <span aria-hidden="true" style="padding: 0 .4rem;">&middot;</span>
        <span>Where elite software architecture meets luxury design.</span>
    </footer>
@else
    <footer class="mt-10 border-t border-white/10 pt-6 text-center text-xs leading-6 text-slate-400 sm:flex sm:items-center sm:justify-between sm:text-left">
        <p class="font-semibold tracking-wide text-slate-200">Asah Apex</p>
        <p>Where elite software architecture meets luxury design.</p>
    </footer>
@endif
