<x-layouts.member>
    <div class="max-w-6xl">
        <p class="mb-1 font-mono text-xs uppercase tracking-widest" style="color: var(--color-gold);">Your Giving</p>
        <h2 class="font-display text-3xl">My Donations</h2>
        <p class="mb-8 mt-2 text-sm" style="color: var(--color-mist);">Submit a payment for staff verification, then view your confirmed giving history in one place.</p>

        @if (session('success'))
            <div class="mb-6 rounded-lg p-4 text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg p-4 text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="mb-8 rounded-xl p-5" style="background-color: var(--color-ink-panel);">
            <p class="mb-1 text-xs uppercase tracking-wide" style="color: var(--color-gold);">Total Confirmed Giving</p>
            <p class="font-display text-3xl">GHS {{ number_format($total, 2) }}</p>
            <p class="mt-2 text-xs" style="color: var(--color-mist);">Only donations verified by parish staff are included in this total.</p>
        </div>

        @if ($donationAccounts->isNotEmpty())
            <section class="mb-10">
                <div class="mb-4">
                    <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--color-gold);">Payment details</p>
                    <h3 class="mt-1 font-display text-2xl">Give to the right account</h3>
                    <p class="mt-1 text-sm" style="color: var(--color-mist);">Choose the parish or youth account that matches your donation, then submit the payment reference below for verification.</p>
                </div>

                <div class="grid gap-5 lg:grid-cols-2">
                    @foreach ($donationAccounts as $account)
                        <article @class([
                            'relative overflow-hidden rounded-2xl border p-6 shadow-lg',
                            'border-amber-300/35' => $account->theme === 'parish',
                            'border-yellow-300/30' => $account->theme === 'youth',
                            'border-slate-600' => $account->theme === 'navy',
                        ])
                        @if ($account->theme === 'parish')
                            style="background-image: linear-gradient(135deg, rgba(4, 17, 43, 0.96), rgba(4, 17, 43, 0.82)), url('https://images.unsplash.com/photo-1605638482965-32eaa10a9426?auto=format&amp;fit=crop&amp;w=1400&amp;q=80'); background-position: center; background-size: cover;"
                        @elseif ($account->theme === 'youth')
                            style="background: radial-gradient(circle at top right, rgba(245, 196, 80, 0.34), transparent 42%), linear-gradient(135deg, #0b1d3a 0%, #172f58 56%, #102447 100%);"
                        @else
                            style="background: linear-gradient(135deg, #0a1a35, #172c50);"
                        @endif>
                            <div class="relative">
                                <div class="mb-5 flex items-start justify-between gap-4">
                                    <div>
                                        <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-amber-200">
                                            {{ $account->theme === 'youth' ? 'Youth Giving' : 'Parish Giving' }}
                                        </span>
                                        <h4 class="mt-3 font-display text-2xl text-white">{{ $account->title }}</h4>
                                        @if ($account->subtitle)
                                            <p class="mt-1 text-sm text-slate-200">{{ $account->subtitle }}</p>
                                        @endif
                                    </div>
                                    <x-heroicon-o-credit-card class="h-8 w-8 shrink-0 text-amber-200" />
                                </div>

                                <dl class="grid gap-3">
                                    @foreach ($account->payment_details ?? [] as $label => $value)
                                        @if (filled($label) && filled($value))
                                            <div class="rounded-xl border border-white/15 bg-slate-950/30 px-4 py-3 backdrop-blur-sm">
                                                <dt class="text-xs font-semibold uppercase tracking-wide text-amber-200">{{ $label }}</dt>
                                                <dd class="mt-1 break-words font-mono text-base font-semibold tracking-wide text-white">{{ $value }}</dd>
                                            </div>
                                        @endif
                                    @endforeach
                                </dl>

                                @if ($account->instructions)
                                    <p class="mt-4 border-l-2 border-amber-300 pl-3 text-sm leading-6 text-slate-100">{{ $account->instructions }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="grid gap-8 xl:grid-cols-2">
            <section class="rounded-xl p-5" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                <h3 class="font-display text-xl">Submit a Donation Payment</h3>
                <p class="mb-5 mt-1 text-sm text-slate-600">Your request is sent to parish staff for verification. It becomes an official donation only after payment is confirmed.</p>

                <form method="POST" action="{{ route('member.donations.requests.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="category" class="mb-1 block text-sm font-medium">Donation Type</label>
                            <select id="category" name="category" required class="w-full rounded-lg border px-3 py-2">
                                <option value="">Select donation type</option>
                                @foreach (\App\Models\Donation::CATEGORIES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="amount" class="mb-1 block text-sm font-medium">Amount (GHS)</label>
                            <input id="amount" type="number" name="amount" value="{{ old('amount') }}" min="0.01" step="0.01" required class="w-full rounded-lg border px-3 py-2" placeholder="0.00">
                        </div>
                        <div>
                            <label for="payment_method" class="mb-1 block text-sm font-medium">Payment Method</label>
                            <select id="payment_method" name="payment_method" required class="w-full rounded-lg border px-3 py-2">
                                <option value="">Select payment method</option>
                                @foreach (\App\Models\Donation::PAYMENT_METHODS as $value => $label)
                                    <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="transaction_reference" class="mb-1 block text-sm font-medium">Payment Reference</label>
                            <input id="transaction_reference" type="text" name="transaction_reference" value="{{ old('transaction_reference') }}" class="w-full rounded-lg border px-3 py-2" placeholder="MoMo, bank, or cheque reference">
                            <p class="mt-1 text-xs text-slate-500">Required for MoMo, bank transfer, and cheque. Optional for cash.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="payment_proof" class="mb-1 block text-sm font-medium">Payment Proof <span class="text-slate-400">(optional)</span></label>
                            <input id="payment_proof" type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" class="block w-full rounded-lg border bg-white px-3 py-2 text-sm">
                            <p class="mt-1 text-xs text-slate-500">Upload a MoMo screenshot, bank receipt, or PDF. It is private and visible only to parish administrators.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="notes" class="mb-1 block text-sm font-medium">Note <span class="text-slate-400">(optional)</span></label>
                            <textarea id="notes" name="notes" rows="3" class="w-full rounded-lg border px-3 py-2" placeholder="Optional message for parish staff">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="mt-5 rounded-lg px-6 py-3 font-medium transition-transform hover:scale-105" style="background-color: var(--color-gold); color: var(--color-ink-navy);">Submit for Verification</button>
                </form>
            </section>

            <section>
                <h3 class="mb-3 font-display text-xl">Payment Requests</h3>
                <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-700 text-left text-sm">
                            <thead class="bg-slate-800 text-xs uppercase tracking-wide text-slate-400">
                                <tr><th class="px-4 py-3">Type</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3">Submitted</th><th class="px-4 py-3">Status</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @forelse ($donationRequests as $donationRequest)
                                    <tr class="text-slate-300">
                                        <td class="px-4 py-4"><p class="font-medium text-white">{{ \App\Models\Donation::CATEGORIES[$donationRequest->category] ?? ucfirst(str_replace('_', ' ', $donationRequest->category)) }}</p><p class="mt-1 text-xs text-slate-500">{{ \App\Models\Donation::PAYMENT_METHODS[$donationRequest->payment_method] ?? ucfirst(str_replace('_', ' ', $donationRequest->payment_method)) }}@if ($donationRequest->payment_proof_path) - Proof attached @endif</p></td>
                                        <td class="whitespace-nowrap px-4 py-4">GHS {{ number_format((float) $donationRequest->amount, 2) }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-slate-400">{{ $donationRequest->created_at->format('j M Y') }}</td>
                                        <td class="px-4 py-4">
                                            <span @class([
                                                'rounded-full px-3 py-1 text-xs font-medium',
                                                'bg-amber-400/15 text-amber-300' => $donationRequest->status === 'pending',
                                                'bg-emerald-400/15 text-emerald-300' => $donationRequest->status === 'approved',
                                                'bg-rose-400/15 text-rose-300' => $donationRequest->status === 'rejected',
                                            ])>{{ $donationRequest->status_label }}</span>
                                            @if ($donationRequest->review_notes)
                                                <p class="mt-2 max-w-48 text-xs text-slate-400">{{ $donationRequest->review_notes }}</p>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400">No donation requests submitted yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <section class="mt-10">
            <h3 class="mb-3 font-display text-xl">Confirmed Giving History</h3>
            <div class="grid gap-3">
                @forelse ($donations as $donation)
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl p-4" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                        <div>
                            <p class="font-display font-semibold">{{ \App\Models\Donation::CATEGORIES[$donation->category] ?? ucfirst(str_replace('_', ' ', $donation->category)) }}</p>
                            <p class="text-xs font-mono text-gray-400">{{ $donation->date->format('M j, Y') }} - {{ $donation->receipt_number }}</p>
                            <p class="text-xs text-gray-500">{{ \App\Models\Donation::PAYMENT_METHODS[$donation->payment_method] ?? ucfirst(str_replace('_', ' ', $donation->payment_method)) }}</p>
                        </div>
                        <p class="font-display text-lg font-semibold" style="color: var(--color-gold);">GHS {{ number_format((float) $donation->amount, 2) }}</p>
                    </div>
                @empty
                    <p class="text-sm" style="color: var(--color-mist);">No confirmed donations recorded yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.member>
