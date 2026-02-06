@component('shop.account.layout')
    <div class="space-y-8">
        <div>
            <div class="text-xs uppercase tracking-widest text-gray-400">Üyelik Bilgileri</div>
            <h1 class="text-3xl font-display">Profil</h1>
            <p class="text-gray-500">Teslimat ve fatura bilgilerinizi güncelleyin.</p>
        </div>

        @if (session('message'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">
                {{ session('message') }}
            </div>
        @endif

        <form class="space-y-6" method="post" action="{{ route('account.profile.update') }}">
            @csrf
            @method('put')

            <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-4">
                <div class="text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-widest">Kişisel Bilgiler</div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-gray-500">Ad Soyad</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                        @error('name') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">E-posta</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                        @error('email') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-gray-500">Telefon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">İl</label>
                        <input type="text" name="city" value="{{ old('city', $user->city) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-gray-500">İlçe</label>
                        <input type="text" name="district" value="{{ old('district', $user->district) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Adres</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-4">
                <div class="text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-widest">Fatura Bilgileri</div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-gray-500">Fatura Tipi</label>
                        <select name="billing_type" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                            <option value="personal" @selected(old('billing_type', $user->billing_type ?? 'personal') === 'personal')>Bireysel</option>
                            <option value="company" @selected(old('billing_type', $user->billing_type ?? 'personal') === 'company')>Kurumsal</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Ad / Ünvan</label>
                        <input type="text" name="billing_name" value="{{ old('billing_name', $user->billing_name) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-gray-500">Vergi/TC No</label>
                        <input type="text" name="billing_tax_id" value="{{ old('billing_tax_id', $user->billing_tax_id) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Vergi Dairesi</label>
                        <input type="text" name="billing_tax_office" value="{{ old('billing_tax_office', $user->billing_tax_office) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="text-sm text-gray-500">Fatura İl</label>
                        <input type="text" name="billing_city" value="{{ old('billing_city', $user->billing_city) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Fatura İlçe</label>
                        <input type="text" name="billing_district" value="{{ old('billing_district', $user->billing_district) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Fatura Adres</label>
                        <input type="text" name="billing_address" value="{{ old('billing_address', $user->billing_address) }}" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end">
                <button class="rounded-full bg-primary text-white px-8 py-3 text-xs uppercase tracking-widest font-bold hover:opacity-90">Kaydet</button>
            </div>
        </form>
    </div>
@endcomponent
