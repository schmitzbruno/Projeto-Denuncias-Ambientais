<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3° Pelotão Ambiental da Brigada Militar de Torres</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- CSS do Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>

<body>
    <!-- Header -->
    <header class="header fade-in-up">
        <div class="header-content">
            <!-- Brasão Esquerda -->
            <div class="brasao-container">
                <img src="/img/Brasão_Brigada_Militar_do_Rio_Grande_do_Sul.png"
                     alt="Brasão da Brigada Militar do Rio Grande do Sul"
                     class="brasao-img">
            </div>

            <!-- Texto Central -->
            <div class="texto-central">
                <h1 class="header-title">3° Pelotão Ambiental de Torres</h1>
                <p class="header-subtitle">Denúncias Ambientais</p>
            </div>

            <!-- Brasão Direita -->
            <div class="brasao-container">
                <img src="/img/cabm.png"
                     alt="Brasão do Comando Ambiental"
                     class="brasao-img">
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Mensagens de sucesso/erro -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="info-card fade-in-up">
            <h2 class="info-title text-lg">
                O 3° Pelotão Ambiental da Brigada Militar de Torres é responsável pelos seguintes municípios:
            </h2>
            <div class="cities">
                <span class="city-tag text-sm">Torres</span>
                <span class="city-tag text-sm">Arroio do Sal</span>
                <span class="city-tag text-sm">Dom Pedro de Alcântara</span>
                <span class="city-tag text-sm">Morrinhos do Sul</span>
                <span class="city-tag text-sm">Mampituba</span>
                <span class="city-tag text-sm">Três Cachoeiras</span>
                <span class="city-tag text-sm">Três Forquilhas</span>
            </div>
        </div>

        <div class="form-container fade-in-up">
            <h2 class="form-title text-lg">📝 Faça aqui sua Denúncia Ambiental</h2>
            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="text-sm">👤 Nome Completo:</label>
                        <input type="text" id="name" name="name" required placeholder="Digite seu nome completo" value="{{ old('name') }}">
                        @error('name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="phone" class="text-sm">📱 Telefone:</label>
                        <input type="tel" id="phone" name="phone" required pattern="\d{10,11}" placeholder="(XX) XXXXX-XXXX" value="{{ old('phone') }}">
                        @error('phone')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="cidade" class="text-sm">🏙️ Cidade que o fato está ocorrendo:</label>
                        <select id="cidade" name="cidade_category" required>
                            <option value="">Selecione a cidade</option>
                            <option value="arroio do sal" {{ old('cidade_category') == 'arroio do sal' ? 'selected' : '' }}>Arroio do Sal</option>
                            <option value="dom pedro de alcantara" {{ old('cidade_category') == 'dom pedro de alcantara' ? 'selected' : '' }}>Dom Pedro de Alcântara</option>
                            <option value="mampituba" {{ old('cidade_category') == 'mampituba' ? 'selected' : '' }}>Mampituba</option>
                            <option value="morrinhos do sul" {{ old('cidade_category') == 'morrinhos do sul' ? 'selected' : '' }}>Morrinhos do Sul</option>
                            <option value="torres" {{ old('cidade_category') == 'torres' ? 'selected' : '' }}>Torres</option>
                            <option value="tres cachoeiras" {{ old('cidade_category') == 'tres cachoeiras' ? 'selected' : '' }}>Três Cachoeiras</option>
                            <option value="tres forquilhas" {{ old('cidade_category') == 'tres forquilhas' ? 'selected' : '' }}>Três Forquilhas</option>
                        </select>
                        @error('cidade_category')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="address" class="text-sm">📍 Endereço/Local da denúncia:</label>
                        <input type="text" id="address" name="address" required placeholder="Rua, número, bairro, ponto de referência" value="{{ old('address') }}">
                        @error('address')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Seção do mapa com busca de endereço -->
                <div class="form-group">
                    <label class="text-sm">🗺️ Localização no mapa:</label>
                    <div style="margin-bottom: 10px;">
                        <button type="button" id="buscar-endereco" class="btn btn-secondary" style="background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">
                            🔍 Buscar Endereço no Mapa
                        </button>
                        <button type="button" id="localizar-atual" class="btn btn-secondary" style="background: #007bff; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer;">
                            📍 Usar Minha Localização
                        </button>
                    </div>
                    <div id="mapa" style="height: 400px; border: 1px solid #ddd; border-radius: 5px; margin: 10px 0;"></div>
                    <p class="text-sm" style="color: #666; margin-top: 5px;">
                        💡 Dica: Digite o endereço acima e clique em "Buscar Endereço" ou clique diretamente no mapa para marcar o local exato.
                    </p>
                    <div style="margin-top: 10px;">
                        <small id="coordenadas-display" style="color: #666;"></small>
                    </div>

                    <!-- Campos ocultos para armazenar as coordenadas -->
                    <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">

                    @error('latitude')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    @error('longitude')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="crime" class="text-sm">⚖️ Tipo de Crime Ambiental:</label>
                    <select id="crime" name="crime_category" required>
                        <option value="">Selecione o tipo de crime</option>
                        <option value="atividade sem licenciamento ambiental" {{ old('crime_category') == 'atividade sem licenciamento ambiental' ? 'selected' : '' }}>🏭 Atividade sem Licenciamento Ambiental</option>
                        <option value="desmatamento" {{ old('crime_category') == 'desmatamento' ? 'selected' : '' }}>🌳 Desmatamento</option>
                        <option value="maus tratos" {{ old('crime_category') == 'maus tratos' ? 'selected' : '' }}>🐕 Maus Tratos a Animais</option>
                        <option value="passaro em cativeiro" {{ old('crime_category') == 'passaro em cativeiro' ? 'selected' : '' }}>🦜 Pássaros em Cativeiro</option>
                         <option value="pesca ilegal" {{ old('crime_category') == 'pesca ilegal' ? 'selected' : '' }}>🎣 Pesca Ilegal</option>
                        <option value="poluicao" {{ old('crime_category') == 'poluicao' ? 'selected' : '' }}>🏭 Poluição</option>
                        <option value="rinhas de galos" {{ old('crime_category') == 'rinhas de galos' ? 'selected' : '' }}>🐓 Rinha de Galos</option>
                        <option value="outros crimes" {{ old('crime_category') == 'outros crimes' ? 'selected' : '' }}>❓ Outros Crimes Ambientais</option>
                    </select>
                    @error('crime_category')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="text-sm">📄 Descrição Detalhada do Fato:</label>
                    <textarea id="description" name="description" required placeholder="Descreva detalhadamente o que aconteceu, quando, onde, se há testemunhas, o nome do autor, pontos de referência, características, etc. Quanto mais detalhes, melhor será a averiguação da denúncia.">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="attachments" class="text-sm"><b>📎Anexar Arquivos </b>(opcional) :</label>
                    <input type="file" id= "attachments" name="attachments[]" multiple accept="image/*,.pdf,.doc,.docx" class="file-input-hidden">
                    <button type="button" onclick="document.getElementById('attachments').click()" class="btn btn-file-upload">
                        📁 Escolher Arquivos
                    </button>
                    <div id="file-list" class="file-list"></div>
                    @error('attachments')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="alert alert-warning fade-in-up">
                    <h4 class="alert-title">⚠️ Informações Importantes:</h4>
                    <ul>
                        <li>Todas as informações serão tratadas com sigilo.</li>
                        <li>Denúncias falsas podem gerar responsabilização civil e criminal.</li>
                        <li>Você pode acompanhar o andamento da sua denúncia.</li>
                        <li>Em casos de emergência, ligue 190!</li>
                        <li>As coordenadas do mapa ajudam nossa equipe a localizar o local mais rapidamente.</li>
                    </ul>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">👮‍♂️ Enviar Denúncia</button>
                </div>
            </form>
        </div>

        <div class="footer fade-in-up">
            <div class="adress">
                3° Pelotão Ambiental da Brigada Militar - RS <br>
                Rua Hermenegildo Prudencio Torres, 366, Igra <br>
                Torres - Rio Grande do Sul <br>
                95580-000 <br>
                Fone: (51) 98608-0839
            </div>
            <div class="footer-icon"><br>🌱</div>
            <div class="footer-text">
                Protegendo o meio ambiente<br>
            </div>
        </div>
    </div>

    <!-- JavaScript do Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // Configuração do mapa centrado na região de Torres, RS
        var mapa = L.map('mapa').setView([-29.3349, -49.7267], 11);

        // Adicionar camada do mapa
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(mapa);

        // Variável para armazenar o marcador
        var marcador = null;

        // Função para adicionar marcador
        function adicionarMarcador(lat, lng, endereco = '') {
            // Remove marcador anterior se existir
            if (marcador !== null) {
                mapa.removeLayer(marcador);
            }

            // Adiciona novo marcador
            var popupText = 'Local da denúncia<br>Lat: ' + lat.toFixed(6) + '<br>Lng: ' + lng.toFixed(6);
            if (endereco) {
                popupText = endereco + '<br>' + popupText;
            }

            marcador = L.marker([lat, lng]).addTo(mapa)
                .bindPopup(popupText)
                .openPopup();

            // Preenche os campos ocultos
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            // Atualiza o display das coordenadas
            document.getElementById('coordenadas-display').innerHTML =
                'Coordenadas selecionadas: ' + lat.toFixed(6) + ', ' + lng.toFixed(6);

            console.log('Coordenadas selecionadas:', lat, lng);
        }

        // Evento de clique no mapa
        mapa.on('click', function(e) {
            adicionarMarcador(e.latlng.lat, e.latlng.lng);
        });

        // Função para buscar endereço usando Nominatim (OpenStreetMap)
        async function buscarEndereco() {
            var endereco = document.getElementById('address').value;
            if (!endereco) {
                alert('Por favor, digite um endereço primeiro.');
                return;
            }

            // Adicionar a região para melhorar a busca
            var enderecoCompleto = endereco + ', Rio Grande do Sul, Brasil';

            try {
                document.getElementById('buscar-endereco').innerHTML = '🔍 Buscando...';
                document.getElementById('buscar-endereco').disabled = true;

                var response = await fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(enderecoCompleto) + '&limit=1');
                var data = await response.json();

                if (data.length > 0) {
                    var lat = parseFloat(data[0].lat);
                    var lng = parseFloat(data[0].lon);

                    // Centralizar o mapa no local encontrado
                    mapa.setView([lat, lng], 16);

                    // Adicionar marcador
                    adicionarMarcador(lat, lng, data[0].display_name);

                    alert('Endereço encontrado! Verifique se o marcador está no local correto.');
                } else {
                    alert('Endereço não encontrado. Tente ser mais específico ou clique diretamente no mapa.');
                }
            } catch (error) {
                console.error('Erro ao buscar endereço:', error);
                alert('Erro ao buscar o endereço. Tente novamente ou marque manualmente no mapa.');
            } finally {
                document.getElementById('buscar-endereco').innerHTML = '🔍 Buscar Endereço no Mapa';
                document.getElementById('buscar-endereco').disabled = false;
            }
        }

        // Função para obter localização atual
        function obterLocalizacaoAtual() {
            if (!navigator.geolocation) {
                alert('Geolocalização não é suportada pelo seu navegador.');
                return;
            }

            document.getElementById('localizar-atual').innerHTML = '📍 Localizando...';
            document.getElementById('localizar-atual').disabled = true;

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;

                    mapa.setView([lat, lng], 16);
                    adicionarMarcador(lat, lng, 'Sua localização atual');

                    alert('Localização obtida! Verifique se está correta.');
                },
                function(error) {
                    var errorMsg;
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMsg = "Permissão negada para obter localização.";
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMsg = "Informação de localização indisponível.";
                            break;
                        case error.TIMEOUT:
                            errorMsg = "Timeout ao obter localização.";
                            break;
                        default:
                            errorMsg = "Erro desconhecido ao obter localização.";
                            break;
                    }
                    alert(errorMsg);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000
                }
            );

            document.getElementById('localizar-atual').innerHTML = '📍 Usar Minha Localização';
            document.getElementById('localizar-atual').disabled = false;
        }

        // Adicionar eventos aos botões
        document.getElementById('buscar-endereco').addEventListener('click', buscarEndereco);
        document.getElementById('localizar-atual').addEventListener('click', obterLocalizacaoAtual);

        // Buscar automaticamente quando pressionar Enter no campo de endereço
        document.getElementById('address').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                buscarEndereco();
            }
        });

        // Se já houver coordenadas (ex: ao voltar com erro de validação)
        document.addEventListener('DOMContentLoaded', function() {
            var lat = document.getElementById('latitude').value;
            var lng = document.getElementById('longitude').value;

            if (lat && lng) {
                adicionarMarcador(parseFloat(lat), parseFloat(lng));
                mapa.setView([lat, lng], 15);
            }
        });

        // Função para centralizar o mapa baseado na cidade selecionada
        document.getElementById('cidade').addEventListener('change', function() {
            var cidade = this.value;
            var coordenadas = {
                'torres': [-29.3349, -49.7267],
                'arroio do sal': [-29.5342, -49.9234],
                'dom pedro de alcantara': [-29.3667, -49.8333],
                'morrinhos do sul': [-29.3500, -49.9167],
                'mampituba': [-29.1667, -49.9667],
                'tres cachoeiras': [-29.4500, -50.2333],
                'tres forquilhas': [-29.3833, -50.1167]
            };

            if (coordenadas[cidade]) {
                mapa.setView(coordenadas[cidade], 13);
            }
        });

        // Validação antes do envio do formulário
        document.querySelector('form').addEventListener('submit', function(e) {
            var lat = document.getElementById('latitude').value;
            var lng = document.getElementById('longitude').value;

            if (!lat || !lng) {
                e.preventDefault();
                alert('Por favor, marque a localização no mapa antes de enviar a denúncia.');
                return false;
            }
        });
    </script>

    <script>
        // Script existente dos arquivos
        document.getElementById('attachments').addEventListener('change', function(e) {
            const fileList = document.getElementById('file-list');
            if (e.target.files.length > 0) {
                const files = Array.from(e.target.files).map(file => file.name).join(', ');
                fileList.innerHTML = `Arquivos selecionados: ${files}`;
            } else {
                fileList.innerHTML = '';
            }
        });
    </script>
</body>
</html>
