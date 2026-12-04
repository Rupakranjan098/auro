@extends('admin.layouts.admin')

@section('title', 'Payment Gateway Settings | AURA Restaurant')

@section('admin-content')
<div class="space-y-8">
    
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <div class="flex items-center gap-2 text-xs text-gold-400 font-bold uppercase tracking-widest mb-1">
                <span>Settings</span> <i class="fa-solid fa-chevron-right text-[9px]"></i> <span>Payment Gateway</span>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Payment Gateway Management</h1>
            <p class="text-xs text-gray-400 mt-1">
                Configure Razorpay, Stripe, and Cashfree dynamically without touching source code or .env files.
            </p>
        </div>

        <div class="flex items-center gap-2 text-xs bg-emerald-950 p-2 rounded-xl border border-gold-500/30 text-gray-300">
            <i class="fa-solid fa-lock text-gold-400"></i>
            <span>Secrets Encrypted with AES-256</span>
        </div>
    </div>

    <!-- Gateway Config Cards -->
    <div class="grid grid-cols-1 gap-8">
        @foreach($gateways as $gw)
        <div class="admin-card rounded-2xl p-6 sm:p-8 space-y-6 shadow-2xl relative {{ $gw->is_default ? 'ring-2 ring-gold-500/60' : '' }}">
            
            <!-- Gateway Top Header & Status Indicators (Mandatory per Section 1) -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between pb-6 border-b border-emerald-900/80 gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-950 border border-gold-500/40 flex items-center justify-center text-xl text-gold-400 shadow-md">
                        @if($gw->provider === 'razorpay')
                        <i class="fa-solid fa-bolt"></i>
                        @elseif($gw->provider === 'stripe')
                        <i class="fa-brands fa-stripe"></i>
                        @else
                        <i class="fa-solid fa-wallet"></i>
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="font-serif text-xl font-bold text-white">{{ $gw->name }}</h2>
                            @if($gw->is_default)
                            <span class="px-2.5 py-0.5 rounded-full bg-gold-500 text-emerald-950 text-[10px] font-black uppercase tracking-wider">
                                DEFAULT GATEWAY
                            </span>
                            @endif
                        </div>
                        <span class="text-xs text-gray-400 font-mono">Provider: {{ $gw->provider }}</span>
                    </div>
                </div>

                <!-- Status Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Active / Inactive Pill -->
                    @if($gw->is_active)
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 text-xs font-bold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Active
                    </span>
                    @else
                    <span class="px-3 py-1 rounded-full bg-gray-800 text-gray-400 border border-gray-700 text-xs font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-gray-500"></span> Inactive
                    </span>
                    @endif

                    <!-- Test Mode / Live Mode Pill -->
                    @if($gw->mode === 'test')
                    <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-xs font-bold uppercase tracking-wider">
                        Test Mode
                    </span>
                    @else
                    <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 border border-blue-500/40 text-xs font-bold uppercase tracking-wider">
                        Live Mode
                    </span>
                    @endif

                    <!-- Configured / Missing Pill -->
                    @if($gw->isConfigured())
                    <span class="px-3 py-1 rounded-full bg-green-950 text-green-300 border border-green-500/30 text-xs font-semibold">
                        <i class="fa-solid fa-circle-check text-[10px] mr-1"></i> Credentials Configured
                    </span>
                    @else
                    <span class="px-3 py-1 rounded-full bg-red-950 text-red-300 border border-red-500/30 text-xs font-semibold">
                        <i class="fa-solid fa-circle-exclamation text-[10px] mr-1"></i> Credentials Missing
                    </span>
                    @endif
                </div>
            </div>

            <!-- Configuration Form -->
            <form action="{{ route('admin.settings.payment-gateways.update', $gw->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Display Name -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gold-300 mb-1.5">Gateway Display Name</label>
                        <input type="text" name="name" value="{{ $gw->name }}" required class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-gold-400">
                    </div>

                    <!-- Environment Mode Toggle (Test Mode vs Live Mode) -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gold-300 mb-1.5">Operating Mode</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer border border-gold-500/30 rounded-xl p-2.5 text-center flex items-center justify-center gap-2 transition {{ $gw->mode === 'test' ? 'bg-amber-950/60 border-amber-400 text-amber-200 font-bold' : 'bg-emerald-950/60 text-gray-400' }}">
                                <input type="radio" name="mode" value="test" {{ $gw->mode === 'test' ? 'checked' : '' }} class="accent-amber-400">
                                <span class="text-xs">Test Mode</span>
                            </label>
                            <label class="cursor-pointer border border-gold-500/30 rounded-xl p-2.5 text-center flex items-center justify-center gap-2 transition {{ $gw->mode === 'live' ? 'bg-blue-950/60 border-blue-400 text-blue-200 font-bold' : 'bg-emerald-950/60 text-gray-400' }}">
                                <input type="radio" name="mode" value="live" {{ $gw->mode === 'live' ? 'checked' : '' }} class="accent-blue-400">
                                <span class="text-xs">Live Mode</span>
                            </label>
                        </div>
                    </div>

                    <!-- Public Key / Key ID -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-gold-300">
                                Public Key / Key ID
                            </label>
                            <span class="text-[10px] text-gray-400">Safe for client headers</span>
                        </div>
                        <input type="text" name="key_id" value="{{ $gw->key_id }}" placeholder="e.g. rzp_test_... or pk_test_..." class="w-full font-mono bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-gold-400">
                    </div>

                    <!-- Secret Key (with Show / Hide Toggle) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-gold-300">
                                Secret Key <span class="text-[10px] text-gray-400 font-normal">(Encrypted)</span>
                            </label>
                            <button type="button" onclick="toggleSecretVisibility('secret-{{ $gw->id }}', this)" class="text-[11px] text-gold-400 hover:text-gold-300 flex items-center gap-1 font-semibold">
                                <i class="fa-solid fa-eye text-[10px]"></i> <span>Show</span>
                            </button>
                        </div>
                        <div class="relative">
                            <input type="password" id="secret-{{ $gw->id }}" name="secret_key" value="{{ $gw->getSecretKey() }}" placeholder="{{ $gw->isConfigured() ? '••••••••••••••••' : 'Paste API Secret Key' }}" class="w-full font-mono bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-gold-400 pr-10">
                            <button type="button" onclick="copyInput('secret-{{ $gw->id }}')" class="absolute right-3 top-2.5 text-gray-400 hover:text-gold-300" title="Copy to clipboard">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Webhook Secret -->
                    <div class="md:col-span-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-gold-300">
                                Webhook Secret <span class="text-[10px] text-gray-400 font-normal">(For asynchronous transaction verifications)</span>
                            </label>
                            <button type="button" onclick="toggleSecretVisibility('webhook-{{ $gw->id }}', this)" class="text-[11px] text-gold-400 hover:text-gold-300 flex items-center gap-1 font-semibold">
                                <i class="fa-solid fa-eye text-[10px]"></i> <span>Show</span>
                            </button>
                        </div>
                        <div class="relative">
                            <input type="password" id="webhook-{{ $gw->id }}" name="webhook_secret" value="{{ $gw->getWebhookSecret() }}" placeholder="Paste webhook secret from provider dashboard" class="w-full font-mono bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-gold-400 pr-10">
                            <button type="button" onclick="copyInput('webhook-{{ $gw->id }}')" class="absolute right-3 top-2.5 text-gray-400 hover:text-gold-300" title="Copy to clipboard">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                        <span class="text-[11px] text-gray-400 mt-1 block">
                            Webhook Callback URL: <code class="text-gold-300 font-mono">{{ url('/payment/webhook/' . $gw->provider) }}</code>
                        </span>
                    </div>

                </div>

                <!-- Enable / Disable Toggle -->
                <div class="pt-4 border-t border-emerald-900/80 flex items-center justify-between">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $gw->is_active ? 'checked' : '' }} class="w-4 h-4 rounded accent-gold-500">
                        <div>
                            <span class="text-xs font-bold text-white block">Enable this Payment Gateway</span>
                            <span class="text-[11px] text-gray-400">Available to customers at online checkout when enabled</span>
                        </div>
                    </label>

                    <!-- Form Action Buttons -->
                    <div class="flex items-center gap-3">
                        <button type="submit" class="px-5 py-2.5 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider shadow-lg">
                            <i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Configuration
                        </button>
                    </div>
                </div>
            </form>

            <!-- Test Connection & Auxiliary Actions (Mandatory per Section 1) -->
            <div class="pt-4 border-t border-emerald-900/60 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <!-- Test Connection Button -->
                    <button type="button" onclick="testGatewayConnection({{ $gw->id }})" id="btn-test-{{ $gw->id }}" class="px-4 py-2 rounded-xl bg-emerald-900/80 border border-gold-500/40 text-gold-300 hover:bg-emerald-800 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition">
                        <i class="fa-solid fa-plug text-gold-400"></i> Test Connection
                    </button>

                    <!-- Set Default Gateway Button -->
                    @if(!$gw->is_default)
                    <form action="{{ route('admin.settings.payment-gateways.default', $gw->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-gray-800 hover:bg-gray-700 text-gray-300 text-xs font-bold uppercase tracking-wider transition">
                            Set as Default
                        </button>
                    </form>
                    @endif
                </div>

                <!-- Reset Configuration Button -->
                <form action="{{ route('admin.settings.payment-gateways.reset', $gw->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to clear credentials for {{ $gw->name }}?');">
                    @csrf
                    <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition flex items-center gap-1">
                        <i class="fa-solid fa-rotate-left"></i> Reset Configuration
                    </button>
                </form>
            </div>

            <!-- Test Connection Result Notification -->
            <div id="test-result-{{ $gw->id }}" class="hidden text-xs p-3.5 rounded-xl"></div>

        </div>
        @endforeach
    </div>

</div>

<script>
function toggleSecretVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const span = btn.querySelector('span');
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        span.textContent = 'Hide';
        icon.className = 'fa-solid fa-eye-slash text-[10px]';
    } else {
        input.type = 'password';
        span.textContent = 'Show';
        icon.className = 'fa-solid fa-eye text-[10px]';
    }
}

function copyInput(inputId) {
    const input = document.getElementById(inputId);
    navigator.clipboard.writeText(input.value);
    alert('Copied to clipboard!');
}

async function testGatewayConnection(id) {
    const btn = document.getElementById(`btn-test-${id}`);
    const resBox = document.getElementById(`test-result-${id}`);
    const secretInput = document.getElementById(`secret-${id}`);

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Testing Ping...';
    resBox.classList.add('hidden');

    try {
        const response = await fetch(`/admin/settings/payment-gateways/${id}/test-connection`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                secret_key: secretInput.value
            })
        });

        const data = await response.json();

        if (data.success) {
            resBox.className = 'text-xs p-3.5 rounded-xl bg-emerald-950 border border-emerald-500 text-emerald-200 block';
            resBox.innerHTML = `<i class="fa-solid fa-circle-check text-emerald-400 mr-1.5"></i> <strong>Success:</strong> ${data.message}`;
        } else {
            resBox.className = 'text-xs p-3.5 rounded-xl bg-red-950 border border-red-500 text-red-200 block';
            resBox.innerHTML = `<i class="fa-solid fa-circle-exclamation text-red-400 mr-1.5"></i> <strong>Error:</strong> ${data.message}`;
        }
    } catch (e) {
        resBox.className = 'text-xs p-3.5 rounded-xl bg-red-950 border border-red-500 text-red-200 block';
        resBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-red-400 mr-1.5"></i> Could not connect to API test endpoint.';
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-plug text-gold-400 mr-1.5"></i> Test Connection';
    }
}
</script>
@endsection

