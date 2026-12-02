@csrf
<div class="form-grid">
    <h2 class="form-section-title">Detalles del evento</h2>
    <div class="form-span">
        <label for="event-title">Título</label>
        <input id="event-title" name="title" value="{{ old('title', $event->title ?? '') }}" required>
    </div>
    <div class="form-span">
        <label for="event-description">Descripción</label>
        <textarea id="event-description" name="description" rows="5">{{ old('description', $event->description ?? '') }}</textarea>
    </div>
    <div>
        <label for="event-starts">Comienza</label>
        <input id="event-starts" type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d\TH:i') : '') }}" @unless(isset($event)) min="{{ now()->format('Y-m-d\TH:i') }}" @endunless required>
    </div>
    <div>
        <label for="event-ends">Termina <span class="muted">(opcional)</span></label>
        <input id="event-ends" type="datetime-local" name="ends_at" value="{{ old('ends_at', isset($event) ? $event->ends_at?->format('Y-m-d\TH:i') : '') }}">
    </div>
    <div>
        <label for="event-location">Lugar</label>
        <input id="event-location" name="location_name" value="{{ old('location_name', $event->location_name ?? '') }}">
    </div>
    <div>
        <label for="event-address">Dirección</label>
        <input id="event-address" name="address" value="{{ old('address', $event->address ?? '') }}">
    </div>
    <div>
        <label for="event-city">Ciudad</label>
        <input id="event-city" name="city" value="{{ old('city', $event->city ?? '') }}">
    </div>
    <div>
        <label for="event-price">Precio en euros <span class="muted">(vacío = gratis)</span></label>
        <input id="event-price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $event->price ?? '') }}">
    </div>
    <div>
        <label for="event-capacity">Aforo orientativo <span class="muted">(opcional)</span></label>
        <input id="event-capacity" type="number" min="1" name="max_attendees" value="{{ old('max_attendees', $event->max_attendees ?? '') }}">
        <p class="field-help">Es informativo; no gestiona reservas ni plazas.</p>
    </div>
    @isset($event)
        <div>
            <label for="event-status">Estado</label>
            <select id="event-status" name="status">
                @foreach(\App\Models\Event::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $event->status) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        @if($event->image_url)
            <div class="form-span">
                <p class="field-help">Imagen actual</p>
                <x-image class="image-preview" :src="$event->image_url" alt="Imagen actual de {{ $event->title }}" fallback="event" />
                <label for="event-remove-image">
                    <input id="event-remove-image" type="checkbox" name="remove_image" value="1">
                    Eliminar imagen actual
                </label>
            </div>
        @endif
    @endisset

    <h2 class="form-section-title">Imagen del evento</h2>
    <div class="form-span">
        <label for="event-image">Imagen de portada <span class="muted">(máx. 3 MB)</span></label>
        <input id="event-image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="form-span form-actions">
        <button class="btn btn-primary-action" type="submit"><i class="bi {{ isset($event) ? 'bi-check-lg' : 'bi-calendar-plus' }}" aria-hidden="true"></i> {{ isset($event) ? 'Guardar cambios' : 'Crear evento' }}</button>
        <a class="btn btn-gray" href="{{ isset($event) ? route('events.show', $event) : route('events.index') }}">Cancelar</a>
    </div>
</div>
