@csrf
<div class="form-grid">
    <h2 class="form-section-title">Información de tu perro</h2>
    <div class="form-span">
        <label for="dog-name">Nombre</label>
        <input id="dog-name" name="name" value="{{ old('name', $dog->name ?? '') }}" required>
    </div>
    <div class="form-span">
        <label for="dog-description">Descripción</label>
        <textarea id="dog-description" name="description" rows="4">{{ old('description', $dog->description ?? '') }}</textarea>
    </div>
    <div>
        <label for="dog-birth">Fecha de nacimiento</label>
        <input id="dog-birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($dog) ? $dog->date_of_birth?->format('Y-m-d') : '') }}">
    </div>
    <div>
        <label for="dog-breed">Raza</label>
        <input id="dog-breed" name="breed" value="{{ old('breed', $dog->breed ?? '') }}">
    </div>
    <div>
        <label for="dog-sex">Sexo</label>
        <select id="dog-sex" name="sex" required>
            @foreach(\App\Models\Dog::SEXES as $sex)
                <option value="{{ $sex }}" @selected(old('sex', $dog->sex ?? '') === $sex)>{{ $sex === 'male' ? 'Macho' : 'Hembra' }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="dog-weight">Peso (kg)</label>
        <input id="dog-weight" type="number" step="0.01" min="0" name="weight" value="{{ old('weight', $dog->weight ?? '') }}">
    </div>
    <div>
        <label for="dog-color">Color</label>
        <input id="dog-color" name="color" value="{{ old('color', $dog->color ?? '') }}">
    </div>
    <div>
        <label for="dog-microchip">Microchip</label>
        <input id="dog-microchip" name="microchip_number" value="{{ old('microchip_number', $dog->microchip_number ?? '') }}">
    </div>
    <div class="form-span">
        <label for="dog-neutered">
            <input id="dog-neutered" type="checkbox" name="is_neutered" value="1" @checked(old('is_neutered', $dog->is_neutered ?? false))>
            Esterilizado/a
        </label>
    </div>

    <h2 class="form-section-title">Fotografías</h2>
    @if(isset($dog) && $dog->photos)
        <fieldset class="form-span choice-group">
            <legend>Fotos actuales · selecciona las que quieras eliminar</legend>
            <div class="gallery">
                @foreach($dog->photos as $index => $path)
                    <label class="photo-choice" for="remove-photo-{{ $index }}">
                        <x-image :src="$dog->photo_urls[$index]" alt="Foto {{ $index + 1 }} de {{ $dog->name }}" fallback="dog" />
                        <span><input id="remove-photo-{{ $index }}" type="checkbox" name="remove_photos[]" value="{{ $path }}"> Eliminar</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif
    <div class="form-span">
        <label for="dog-photos">Añadir fotos (máx. 5, 2 MB cada una)</label>
        <input id="dog-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
        <p class="field-help">Formatos admitidos: JPG, PNG y WebP.</p>
    </div>
    <div class="form-span form-actions">
        <button class="btn btn-primary-action" type="submit"><i class="bi {{ isset($dog) ? 'bi-check-lg' : 'bi-plus-lg' }}" aria-hidden="true"></i> Guardar perro</button>
        <a class="btn btn-gray" href="{{ route('dogs.index') }}">Cancelar</a>
    </div>
</div>
