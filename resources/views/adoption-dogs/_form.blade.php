@csrf
<div class="form-grid">
    <h2 class="form-section-title">Sobre el perro</h2>
    <div class="form-span">
        <label for="adoption-dog-name">Nombre</label>
        <input id="adoption-dog-name" name="name" value="{{ old('name', $dog->name ?? '') }}" required>
    </div>
    <div class="form-span">
        <label for="adoption-dog-description">Descripción</label>
        <textarea id="adoption-dog-description" name="description" rows="4">{{ old('description', $dog->description ?? '') }}</textarea>
    </div>
    <div>
        <label for="adoption-dog-birth">Fecha de nacimiento</label>
        <input id="adoption-dog-birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($dog) ? $dog->date_of_birth?->format('Y-m-d') : '') }}">
    </div>
    <div>
        <label for="adoption-dog-breed">Raza</label>
        <input id="adoption-dog-breed" name="breed" value="{{ old('breed', $dog->breed ?? '') }}">
    </div>
    <div>
        <label for="adoption-dog-sex">Sexo</label>
        <select id="adoption-dog-sex" name="sex" required>
            @foreach(\App\Models\AdoptionDog::SEXES as $key => $label)
                <option value="{{ $key }}" @selected(old('sex', $dog->sex ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="adoption-dog-size">Tamaño</label>
        <select id="adoption-dog-size" name="size">
            <option value="">Sin especificar</option>
            @foreach(\App\Models\AdoptionDog::SIZES as $key => $label)
                <option value="{{ $key }}" @selected(old('size', $dog->size ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="adoption-dog-weight">Peso (kg)</label>
        <input id="adoption-dog-weight" type="number" step="0.01" min="0" name="weight" value="{{ old('weight', $dog->weight ?? '') }}">
    </div>
    <div>
        <label for="adoption-dog-color">Color</label>
        <input id="adoption-dog-color" name="color" value="{{ old('color', $dog->color ?? '') }}">
    </div>
    <div>
        <label for="adoption-dog-city">Ciudad</label>
        <input id="adoption-dog-city" name="city" value="{{ old('city', $dog->city ?? '') }}">
    </div>

    <h2 class="form-section-title">Salud y convivencia</h2>
    <fieldset class="form-span choice-group">
        <legend>Características</legend>
        <div class="choice-list">
            @foreach([
                'is_neutered' => 'Esterilizado/a',
                'is_vaccinated' => 'Vacunado/a',
                'is_microchipped' => 'Con microchip',
                'good_with_kids' => 'Bueno con niños',
                'good_with_dogs' => 'Bueno con otros perros',
            ] as $field => $label)
                <label for="adoption-dog-{{ $field }}">
                    <input id="adoption-dog-{{ $field }}" type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $dog->$field ?? false))>
                    {{ $label }}
                </label>
            @endforeach
        </div>
    </fieldset>
    <div class="form-span">
        <label for="adoption-requirements">Requisitos de adopción</label>
        <textarea id="adoption-requirements" name="adoption_requirements" rows="4" placeholder="Indica cualquier requisito importante para su bienestar.">{{ old('adoption_requirements', $dog->adoption_requirements ?? '') }}</textarea>
    </div>

    <h2 class="form-section-title">Fotografías</h2>
    @if(isset($dog) && $dog->photos)
        <fieldset class="form-span choice-group">
            <legend>Fotos actuales · selecciona las que quieras eliminar</legend>
            <div class="gallery">
                @foreach($dog->photos as $index => $path)
                    <label class="photo-choice" for="adoption-remove-photo-{{ $index }}">
                        <x-image :src="$dog->photo_urls[$index]" alt="Foto {{ $index + 1 }} de {{ $dog->name }}" fallback="dog" />
                        <span><input id="adoption-remove-photo-{{ $index }}" type="checkbox" name="remove_photos[]" value="{{ $path }}"> Eliminar</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif
    <div class="form-span">
        <label for="adoption-dog-photos">Añadir fotos (máx. 6, 2 MB cada una)</label>
        <input id="adoption-dog-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
        <p class="field-help">Formatos admitidos: JPG, PNG y WebP.</p>
    </div>
    <div class="form-span form-actions">
        <button class="btn btn-primary-action" type="submit"><i class="bi {{ isset($dog) ? 'bi-check-lg' : 'bi-heart-fill' }}" aria-hidden="true"></i> Guardar anuncio</button>
        <a class="btn btn-gray" href="{{ route('adoption-dogs.index') }}">Cancelar</a>
    </div>
</div>
