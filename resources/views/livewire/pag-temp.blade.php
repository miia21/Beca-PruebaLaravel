<div class="p-4">
    <h2 class="font-bold mb-3">Registro de Temperatura</h2>
    <form wire:submit.prevent="guardar">
        <label>Temperatura máxima:</label>
        <input type="number" wire:model="max">
        <div>
            @error('max') <span class="error">{{ $message }}</span> @enderror 
        </div>
        <label>Temperatura mínima:</label>
        <input type="number" wire:model="min">
        <div>
            @error('min') <span class="error">{{ $message }}</span> @enderror 
        </div>
        <label>Fecha:</label>
        <input type="date" wire:model="fecha">
        <div>
            @error('fecha') <span class="error">{{ $message }}</span> @enderror 
        </div>
        <button type="submit">Guardar</button>
    </form>
    @if(count($arreglo) > 0)
        <h3 class="font-bold mb-3">Temperaturas Registradas</h3>
        <table class="table-auto">
            <thead>
                <tr>
                    <th >Máxima</th>
                    <th >Mínima</th>
                    <th >Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($arreglo as $a)
                    <tr>
                        <td class="text-center">{{ $a['maxima'] }}</td>
                        <td class="text-center">{{ $a['minima'] }}</td>
                        <td class="text-center">{{ $a['fecha'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
