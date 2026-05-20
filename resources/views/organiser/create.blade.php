@extends('layouts.app')
@section('title', 'Create Event')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 animate-fade-in">
        <a href="{{ route('organiser.events') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-violet-600 mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Events
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Create New Event</h1>
        <p class="mt-1 text-gray-500">Fill in the details to publish your event.</p>
    </div>

    <div class="card p-8 animate-slide-up">
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <p class="text-sm font-semibold text-red-700 mb-1">Please fix the following errors:</p>
                @foreach($errors->all() as $error)
                    <p class="text-sm text-red-600">• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('organiser.events.store') }}" enctype="multipart/form-data"
              x-data="eventForm()" class="space-y-6">
            @csrf

            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Event Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}"
                       class="input-field" placeholder="e.g., Tech Innovation Summit 2025" required>
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                <textarea id="description" name="description" rows="5"
                          class="input-field resize-none" placeholder="Describe your event in detail..." required>{{ old('description') }}</textarea>
            </div>

            {{-- Category & Type --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                    <select id="category" name="category" class="select-field" required>
                        <option value="">Select category</option>
                        <option value="workshop" {{ old('category') === 'workshop' ? 'selected' : '' }}>🛠️ Workshop</option>
                        <option value="seminar" {{ old('category') === 'seminar' ? 'selected' : '' }}>🎤 Seminar</option>
                        <option value="hackathon" {{ old('category') === 'hackathon' ? 'selected' : '' }}>💻 Hackathon</option>
                    </select>
                </div>
                <div>
                    <label for="event_type" class="block text-sm font-medium text-gray-700 mb-1.5">Event Type</label>
                    <select id="event_type" name="event_type" x-model="eventType" class="select-field" required>
                        <option value="">Select type</option>
                        <option value="online" {{ old('event_type') === 'online' ? 'selected' : '' }}>🌐 Online</option>
                        <option value="in-person" {{ old('event_type') === 'in-person' ? 'selected' : '' }}>📍 In-Person</option>
                        <option value="hybrid" {{ old('event_type') === 'hybrid' ? 'selected' : '' }}>🔄 Hybrid</option>
                    </select>
                </div>
            </div>

            {{-- Venue (conditional) --}}
            <div x-show="eventType !== 'online'" x-transition>
                <label for="venue" class="block text-sm font-medium text-gray-700 mb-1.5">Venue</label>
                <input type="text" id="venue" name="venue" value="{{ old('venue') }}"
                       class="input-field" placeholder="e.g., Convention Center, 123 Main St, NYC">
            </div>

            {{-- Start Date & End Date --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="event_date" class="block text-sm font-medium text-gray-700 mb-1.5">Start Date & Time</label>
                    <input type="datetime-local" id="event_date" name="event_date" value="{{ old('event_date') }}"
                           class="input-field" required>
                </div>
                <div>
                    <label for="event_end_date" class="block text-sm font-medium text-gray-700 mb-1.5">End Date & Time</label>
                    <input type="datetime-local" id="event_end_date" name="event_end_date" value="{{ old('event_end_date') }}"
                           class="input-field">
                    <p class="text-xs text-gray-400 mt-1">Optional. Leave empty for single-day events.</p>
                </div>
            </div>

            {{-- Price --}}
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1.5">Ticket Price ($)</label>
                <input type="number" id="price" name="price" value="{{ old('price', '0') }}"
                       class="input-field" step="0.01" min="0" placeholder="0.00 for free" required>
            </div>

            {{-- Seats --}}
            <div>
                <label for="total_seats" class="block text-sm font-medium text-gray-700 mb-1.5">Total Seats</label>
                <input type="number" id="total_seats" name="total_seats" value="{{ old('total_seats') }}"
                       class="input-field" min="1" placeholder="e.g., 100" required>
            </div>

            {{-- Banner Image --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Banner Image <span class="text-gray-400">(1200×630 recommended)</span></label>
                <div class="relative" x-data="{ preview: null }">
                    <input type="file" name="banner" accept="image/*" class="hidden" id="banner-input"
                           @change="
                               const file = $event.target.files[0];
                               if (file) {
                                   const reader = new FileReader();
                                   reader.onload = (e) => preview = e.target.result;
                                   reader.readAsDataURL(file);
                               }
                           ">
                    <label for="banner-input"
                           class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer hover:border-violet-400 hover:bg-violet-50/30 transition-all duration-200"
                           :class="{ 'border-violet-400': preview }">
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-full object-cover rounded-xl">
                        </template>
                        <template x-if="!preview">
                            <div class="text-center">
                                <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-sm text-gray-500">Click to upload banner image</p>
                                <p class="text-xs text-gray-400 mt-1">JPEG, PNG, WebP up to 5MB</p>
                            </div>
                        </template>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <button type="submit" class="btn-primary flex-1 !py-3.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Publish Event
                </button>
                <a href="{{ route('organiser.events') }}" class="btn-outline flex-1 !py-3.5">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function eventForm() {
    return {
        eventType: '{{ old('event_type', '') }}',
    };
}
</script>
@endpush
@endsection
