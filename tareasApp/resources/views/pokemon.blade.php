<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Consulta PokeAPI</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 20px auto; }
        img { max-width: 150px; }
        .pokemon-info { margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Buscar Pokémon</h1>
    <input type="text" id="pokemonName" placeholder="Escribe el nombre o ID" />
    <button onclick="fetchPokemon()">Buscar</button>

    <div class="pokemon-info" id="pokemonInfo"></div>

    <script>
        async function fetchPokemon() {
            const name = document.getElementById('pokemonName').value.toLowerCase().trim();
            const infoDiv = document.getElementById('pokemonInfo');
            infoDiv.innerHTML = 'Cargando...';

            if (!name) {
                infoDiv.innerHTML = 'Por favor, escribe un nombre o ID válido.';
                return;
            }

            try {
                const response = await fetch(`https://pokeapi.co/api/v2/pokemon/${name}`);
                if (!response.ok) {
                    throw new Error('Pokémon no encontrado');
                }
                const data = await response.json();

                infoDiv.innerHTML = `
                    <h2>${data.name.toUpperCase()} (ID: ${data.id})</h2>
                    <img src="${data.sprites.front_default}" alt="${data.name}" />
                    <p><strong>Tipo(s):</strong> ${data.types.map(t => t.type.name).join(', ')}</p>
                    <p><strong>Altura:</strong> ${data.height / 10} m</p>
                    <p><strong>Peso:</strong> ${data.weight / 10} kg</p>
                `;
            } catch (error) {
                infoDiv.innerHTML = `<p style="color: red;">${error.message}</p>`;
            }
        }
    </script>
</body>
</html>