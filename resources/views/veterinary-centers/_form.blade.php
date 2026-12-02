@csrf
<div class="form-grid">
    <h2 class="form-section-title">Información del centro</h2>
    <div class="form-span">
        <label for="center-name">Nombre</label>
        <input id="center-name" name="name" value="{{ old('name', $veterinaryCenter->name ?? '') }}" required>
    </div>
    <div class="form-span">
        <label for="center-description">Descripción</label>
        <textarea id="center-description" name="description" rows="4">{{ old('description', $veterinaryCenter->description ?? '') }}</textarea>
    </div>
    <div>
        <label for="center-address">Dirección</label>
        <input id="center-address" name="address" value="{{ old('address', $veterinaryCenter->address ?? '') }}" required>
    </div>
    <div>
        <label for="center-city">Ciudad</label>
        <input id="center-city" name="city" value="{{ old('city', $veterinaryCenter->city ?? '') }}" required>
    </div>
    <div>
        <label for="center-latitude">Latitud</label>
        <input id="center-latitude" type="number" step="0.0000001" min="-90" max="90" name="latitude" value="{{ old('latitude', $veterinaryCenter->latitude ?? '') }}">
    </div>
    <div>
        <label for="center-longitude">Longitud</label>
        <input id="center-longitude" type="number" step="0.0000001" min="-180" max="180" name="longitude" value="{{ old('longitude', $veterinaryCenter->longitude ?? '') }}">
    </div>

    <h2 class="form-section-title">Contacto y servicios</h2>
    <div>
        <label for="center-phone">Teléfono</label>
        <input id="center-phone" name="phone" type="tel" value="{{ old('phone', $veterinaryCenter->phone ?? '') }}">
    </div>
    <div>
        <label for="center-email">Email</label>
        <input id="center-email" type="email" name="email" value="{{ old('email', $veterinaryCenter->email ?? '') }}">
    </div>
    <div class="form-span">
        <label for="center-website">Sitio web</label>
        <input id="center-website" type="url" name="website" value="{{ old('website', $veterinaryCenter->website ?? '') }}">
    </div>
    <div class="form-span">
        <label for="center-hours">Horarios de atención</label>
        <textarea id="center-hours" name="opening_hours" rows="3">{{ old('opening_hours', $veterinaryCenter->opening_hours ?? '') }}</textarea>
    </div>
    <fieldset class="form-span choice-group">
        <legend>Servicios veterinarios</legend>
        <div class="choice-list">
            @foreach(\App\Http\Controllers\VeterinaryCenterController::SERVICES as $service)
                <label for="center-service-{{ $loop->index }}">
                    <input id="center-service-{{ $loop->index }}" type="checkbox" name="services[]" value="{{ $service }}" @checked(in_array($service, old('services', $veterinaryCenter->services ?? []), true))>
                    {{ $service }}
                </label>
            @endforeach
        </div>
    </fieldset>

    <h2 class="form-section-title">Fotografía</h2>
    @if(isset($veterinaryCenter) && $veterinaryCenter->image_url)
        <div class="form-span">
            <p class="field-help">Fotografía actual</p>
            <x-image class="image-preview" :src="$veterinaryCenter->image_url" alt="Fotografía actual de {{ $veterinaryCenter->name }}" fallback="veterinary" />
        </div>
    @endif
    <div class="form-span">
        <label for="center-image">Fotografía (máx. 2 MB, JPG, PNG o WebP)</label>
        <input id="center-image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="form-span form-actions">
        <button class="btn btn-primary-action" type="submit"><i class="bi {{ isset($veterinaryCenter) ? 'bi-check-lg' : 'bi-hospital' }}" aria-hidden="true"></i> Guardar centro</button>
        <a class="btn btn-gray" href="{{ route('veterinary-centers.index') }}">Cancelar</a>
    </div>
</div>
