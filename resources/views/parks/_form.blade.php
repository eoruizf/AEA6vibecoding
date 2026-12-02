@csrf
<div class="form-grid">
    <h2 class="form-section-title">Información del parque</h2>
    <div class="form-span">
        <label for="park-name">Nombre</label>
        <input id="park-name" name="name" value="{{ old('name', $park->name ?? '') }}" required>
    </div>
    <div class="form-span">
        <label for="park-description">Descripción</label>
        <textarea id="park-description" name="description" rows="4">{{ old('description', $park->description ?? '') }}</textarea>
    </div>
    <div>
        <label for="park-address">Dirección</label>
        <input id="park-address" name="address" value="{{ old('address', $park->address ?? '') }}" required>
    </div>
    <div>
        <label for="park-city">Ciudad</label>
        <input id="park-city" name="city" value="{{ old('city', $park->city ?? '') }}" required>
    </div>
    <div>
        <label for="park-latitude">Latitud</label>
        <input id="park-latitude" type="number" step="0.0000001" min="-90" max="90" name="latitude" value="{{ old('latitude', $park->latitude ?? '') }}">
    </div>
    <div>
        <label for="park-longitude">Longitud</label>
        <input id="park-longitude" type="number" step="0.0000001" min="-180" max="180" name="longitude" value="{{ old('longitude', $park->longitude ?? '') }}">
    </div>

    <h2 class="form-section-title">Contacto y servicios</h2>
    <div>
        <label for="park-phone">Teléfono</label>
        <input id="park-phone" name="phone" type="tel" value="{{ old('phone', $park->phone ?? '') }}">
    </div>
    <div>
        <label for="park-email">Email</label>
        <input id="park-email" type="email" name="email" value="{{ old('email', $park->email ?? '') }}">
    </div>
    <div class="form-span">
        <label for="park-website">Sitio web</label>
        <input id="park-website" type="url" name="website" value="{{ old('website', $park->website ?? '') }}">
    </div>
    <div class="form-span">
        <label for="park-hours">Horarios</label>
        <textarea id="park-hours" name="opening_hours" rows="3">{{ old('opening_hours', $park->opening_hours ?? '') }}</textarea>
    </div>
    <fieldset class="form-span choice-group">
        <legend>Servicios disponibles</legend>
        <div class="choice-list">
            @foreach(['Agua', 'Canchas', 'Bancos', 'Bolsas para residuos', 'Zona vallada'] as $service)
                <label for="park-service-{{ $loop->index }}">
                    <input id="park-service-{{ $loop->index }}" type="checkbox" name="services[]" value="{{ $service }}" @checked(in_array($service, old('services', $park->services ?? []), true))>
                    {{ $service }}
                </label>
            @endforeach
        </div>
    </fieldset>
    <div class="form-span">
        <label for="park-dog-zone">
            <input id="park-dog-zone" type="checkbox" name="has_dog_zone" value="1" @checked(old('has_dog_zone', $park->has_dog_zone ?? false))>
            Tiene zona canina
        </label>
    </div>

    <h2 class="form-section-title">Fotografía</h2>
    @if(isset($park) && $park->image_url)
        <div class="form-span">
            <p class="field-help">Fotografía actual</p>
            <x-image class="image-preview" :src="$park->image_url" alt="Fotografía actual de {{ $park->name }}" fallback="park" />
        </div>
    @endif
    <div class="form-span">
        <label for="park-image">Fotografía (máx. 2 MB, JPG, PNG o WebP)</label>
        <input id="park-image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="form-span form-actions">
        <button class="btn btn-primary-action" type="submit"><i class="bi {{ isset($park) ? 'bi-check-lg' : 'bi-geo-alt-fill' }}" aria-hidden="true"></i> Guardar parque</button>
        <a class="btn btn-gray" href="{{ route('parks.index') }}">Cancelar</a>
    </div>
</div>
