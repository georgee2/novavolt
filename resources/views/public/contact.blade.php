<x-layouts.public>

<section class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-secondary to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-4"><div class="w-8 h-px bg-secondary"></div><span class="text-secondary text-xs font-bold uppercase tracking-widest">Get in Touch</span></div>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-white">Contact Us</h1>
        <p class="text-white/70 mt-3 max-w-xl">Tell us about your project and our team will respond within 1–2 business days.</p>
    </div>
</section>

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">

            {{-- Contact form --}}
            <div class="lg:col-span-2">
                @if(session('success'))
                    <div class="alert-success mb-8">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Honeypot --}}
                    <input type="text" name="website" value="" autocomplete="off" style="display:none" tabindex="-1" aria-hidden="true">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="form-label">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-control @error('name') border-red-400 @enderror" autocomplete="name">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="company" class="form-label">Company Name</label>
                            <input type="text" id="company" name="company" value="{{ old('company') }}" class="form-control" autocomplete="organization">
                        </div>
                        <div>
                            <label for="email" class="form-label">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-control @error('email') border-red-400 @enderror" autocomplete="email">
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" autocomplete="tel">
                        </div>
                    </div>

                    <div>
                        <label for="service" class="form-label">Service Needed</label>
                        <select id="service" name="service" class="form-control">
                            <option value="">Select a service…</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->title }}" {{ old('service') === $svc->title ? 'selected' : '' }}>{{ $svc->title }}</option>
                            @endforeach
                            <option value="Other">Other / General Enquiry</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="form-label">Message <span class="text-red-500">*</span></label>
                        <textarea id="message" name="message" rows="5" required class="form-control @error('message') border-red-400 @enderror" placeholder="Describe your project or enquiry…">{{ old('message') }}</textarea>
                        @error('message') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <p class="text-xs text-text-muted">We typically respond within 1–2 business days.</p>
                        <button type="submit" id="contact-submit" class="btn-primary">Send Message</button>
                    </div>
                </form>
            </div>

            {{-- Contact info --}}
            <aside class="space-y-6">
                @php
                    $items = [
                        ['icon' => 'phone', 'label' => 'Phone', 'value' => \App\Models\Setting::get('phone_primary'), 'href' => 'tel:'],
                        ['icon' => 'email', 'label' => 'Email', 'value' => \App\Models\Setting::get('email_primary'), 'href' => 'mailto:'],
                        ['icon' => 'location', 'label' => 'Address', 'value' => \App\Models\Setting::get('address'), 'href' => null],
                    ];
                @endphp
                @foreach($items as $item)
                    @if($item['value'])
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-primary/8 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    @if($item['icon'] === 'phone')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    @elseif($item['icon'] === 'email')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    @endif
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-text-muted uppercase tracking-wider mb-0.5">{{ $item['label'] }}</p>
                                @if($item['href'])
                                    <a href="{{ $item['href'] . $item['value'] }}" class="text-sm font-semibold text-primary hover:text-secondary transition-colors">{{ $item['value'] }}</a>
                                @else
                                    <p class="text-sm text-text">{{ $item['value'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach

                {{-- Map embed --}}
                @php $mapsUrl = \App\Models\Setting::get('google_maps_url'); @endphp
                @if($mapsUrl)
                    <div class="rounded-xl overflow-hidden border border-slate-200 mt-4">
                        <iframe
                            src="{{ $mapsUrl }}"
                            width="100%"
                            height="200"
                            style="border:0"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Office location map"
                        ></iframe>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>

</x-layouts.public>
