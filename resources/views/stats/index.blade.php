@extends('adminlte::page')

@section('title', 'statistiques')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-chart-line text-primary me-2"></i> <strong>Statistiques </strong>
            </h1>
            <p class="text-muted mb-0">Visualiser l'état global des statistiques</p>
        </div>
    </div>
<x-adminlte-card title="informations clés" theme="primary" icon="fas fa-building" collapsible removable>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3 style="font-size: 6rem;">{{ $nombreStructures }}</h3>
                <p>Structures enregistrées</p>
            </div>
            <div class="icon"><i class="fas fa-home"></i></div>
            <a href="#" class="small-box-footer">Plus d'infos <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-dark">
            <div class="inner">
                <h3 style="font-size: 6rem;">{{ $nombrePays }}<sup style="font-size: 20px"></sup></h3>
                <p>Pays couverts</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <a href="#" class="small-box-footer">Détails <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3 style="font-size: 6rem;">{{ $totalprofil }}</h3>
                <p>Profils cible</p>
            </div>
            <div class="icon"><i class="fas fa-user-plus"></i></div>
            <a href="#" class="small-box-footer">Voir plus <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-gray">
            <div class="inner">
                <h3 style="font-size: 6rem;">{{ $totalDomaines }}</h3>
                <p>Domaines couverts</p>
            </div>
            <div class="icon"><i class="fas fa-chart-pie"></i></div>
            <a href="#" class="small-box-footer">Explorer <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div> 
</div>
</x-adminlte-card>


<div style="margin-top: 75px;" class="row">
    <div class="col-md-3">
        <x-adminlte-card title="Répartition par catégorie juridique" theme="warning" icon="fas fa-gavel">
            <canvas id="categorieJuridiqueChart" style="height: 250px;"></canvas>
        </x-adminlte-card>
    </div>

    <div class="col-md-3">
        <x-adminlte-card title="Répartition par type de demande" theme="primary" icon="fas fa-tasks">
            <canvas id="typeDemandeChart" style="height: 250px;"></canvas>
        </x-adminlte-card>
    </div>

    <div class="col-md-3">
            <x-adminlte-card title="Structures par région" theme="warning" icon="fas fa-map-marked-alt">
                <canvas id="regionChart" style="height: 250px;"></canvas>
            </x-adminlte-card>
    </div>

    <div class="col-md-3">
        <x-adminlte-card title="Structures par province" theme="primary" icon="fas fa-map">
            <canvas id="provinceChart" style="height: 250px;"></canvas>
        </x-adminlte-card>
    </div>

    <div class="col-md-3">
        <x-adminlte-card title="Répartition par profil cible" theme="gray" icon="fas fa-users">
            <canvas id="profilCibleChart" style="height: 250px;"></canvas>
        </x-adminlte-card>
    </div>

    <div class="col-md-3">
        <x-adminlte-card title="Structures par domaine d’intervention" theme="dark" icon="fas fa-project-diagram">
            <canvas id="domaineInterventionChart" style="height: 250px;"></canvas>
        </x-adminlte-card>
    </div>

    
    <div class="col-md-6">
        <x-adminlte-card title="Structures par zone d’intervention" theme="primary" icon="fas fa-globe-africa">
            <canvas id="zoneInterventionChart" style="height: 250px;"></canvas>
        </x-adminlte-card>
    </div>

<div ></div>

    <div style="margin-top: 75px;" class="col-md-12">
        <x-adminlte-card title="Carte des structures par région" theme="primary" icon="fas fa-map" collapsible removable>
            <div id="map" style="height: 500px;"></div>
        </x-adminlte-card>
    </div>
</div>

<div style="margin-top: 75px;"></div>

<div class="row">
    <div class="col-12">
        <x-adminlte-card title="Liste complète des structures" theme="primary" icon="fas fa-building" collapsible removable>
            <div class="table-responsive">
                <table id="structuresTable" class="table table-bordered table-striped align-middle">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>#</th>
                            <th>Acronyme</th>
                            <th>Création</th>
                            <th>Pays</th>
                            <th>Cat juridique</th>
                            <th>Cible</th>
                            <th>Contact</th>
                            <th>Domaine(s)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($structures as $structure)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $structure->nom_structure }}">
                                        <strong>{{ $structure->acronyme }}</strong><br>
                                    <small class="text-muted">{{ $structure->nom_structure }}</small>
                                    </span>
                                </td>
                                <td>{{ $structure->date_creation ? \Carbon\Carbon::parse($structure->date_creation)->format('d/m/Y') : 'N/A' }}</td>
                                <td>
                                    @php
                                        $localisation = "{$structure->pays} > {$structure->region} > {$structure->province} > {$structure->zone_intervention}";
                                    @endphp

                                    <span class="badge bg-warning text-white" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $localisation }}">
                                        {{ $structure->pays }}
                                    </span>
                                </td>
                                <td>{{ $structure->categorie_juridique }}</td>
                                <td>{{ $structure->profil_cible }}</td>
                                <td>{{ $structure->telephone }}</td>
<td style="max-width: 250px;">
    @php
        $domaines = $structure->domaines_structure->pluck('nom_domaine');
        $domainesText = $domaines->implode(', ');
    @endphp

    <span data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $domainesText }}">
        @foreach($domaines->take(2) as $domaine)
            <span class="badge bg-warning text-white me-1 mb-1">{{ $domaine }}</span>
        @endforeach

        @if($domaines->count() > 2)
            <span class="badge bg-warning mb-1">+{{ $domaines->count() - 2 }}</span>
        @endif
    </span>
</td>


                                <td class="text-center">

                                    {{-- Bouton "Afficher" : visible pour tous les rôles --}}
                                    <a href="{{ route('structures.show', $structure->id) }}" class="btn btn-xs btn-primary me-1" title="Afficher">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Bouton "Modifier" : visible uniquement pour Admin et Root --}}
                                    @if (in_array(Auth::user()->profil, ['Admin', 'Root']))
                                        <a href="{{ route('structures.edit', $structure->id) }}" class="btn btn-xs btn-warning me-1" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    {{-- Bouton "Supprimer" : visible uniquement pour Root --}}
                                    @if (Auth::user()->profil === 'Root')
                                        <form action="{{ route('structures.destroy', $structure->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette structure ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>


@stop

@push('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
@endpush

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<!-- pour afficher la carte interactive  -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([12.3714, -1.5197], 6); // Coordonnées du Burkina

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Exemple simple d'une région avec nombre de structures
    const regions = [
        { name: 'Centre', lat: 12.3714, lng: -1.5197, total: 10 },
        { name: 'Hauts-Bassins', lat: 11.1, lng: -4.3, total: 5 },
        { name: 'Nord', lat: 13.6, lng: -2.4, total: 8 },
    ];

    regions.forEach(region => {
        L.circleMarker([region.lat, region.lng], {
            radius: 10,
            color: '#002675',
            fillColor: '#f3b202',
            fillOpacity: 0.8
        }).addTo(map).bindPopup(`<b>${region.name}</b><br>${region.total} structures`);
    });
</script>

<script>
    const regions = @json($regions);
    regions.forEach(region => {
        L.circleMarker([region.lat, region.lng], {
            radius: 10,
            color: '#002675',
            fillColor: '#f3b202',
            fillOpacity: 0.8
        }).addTo(map).bindPopup(`<b>${region.name}</b><br>${region.total} structures`);
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Dépendances DataTables avec extensions export -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- Extensions Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake@0.1.70/build/pdfmake.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake@0.1.70/build/vfs_fonts.js"></script>

<script>
 $('#structuresTable').DataTable({
    dom: 'Bfrtip', // B = Buttons, f = search, r = processing, t = table, i = info, p = pagination
    buttons: [
        {
            extend: 'copyHtml5',
            text: 'Copier',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'excelHtml5',
            text: 'Excel',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'csvHtml5',
            text: 'CSV',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'pdfHtml5',
            text: 'PDF',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'print',
            text: 'Imprimer',
            className: 'btn btn-secondary btn-sm'
        }
    ],
    language: {
        url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
    }
});
</script>


<script>
    const typeDemandeChart = new Chart(document.getElementById('typeDemandeChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($parTypeDemande->pluck('type_demande')) !!},
            datasets: [{
                label: 'Structures',
                data: {!! json_encode($parTypeDemande->pluck('total')) !!},
                backgroundColor: 'rgba(13, 110, 253, 1)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    const categorieJuridiqueChart = new Chart(document.getElementById('categorieJuridiqueChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($parCategorieJuridique->pluck('categorie_juridique')) !!},
            datasets: [{
                label: 'Structures',
                data: {!! json_encode($parCategorieJuridique->pluck('total')) !!},
                backgroundColor: 'rgba(255, 193, 7, 0.6)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 1
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    const profilCibleChart = new Chart(document.getElementById('profilCibleChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($parProfil->pluck('profil_cible')) !!},
            datasets: [{
                label: 'Structures',
                data: {!! json_encode($parProfil->pluck('total')) !!},
                backgroundColor: ['#002675', '#f3b202', '#b0baca', '#474239', '#8d835f', '#474239', '#c47904'],
                borderColor: ['#002675', '#f3b202', '#b0baca', '#474239', '#8d835f', '#474239', '#c47904'],
            }]
        },
        options: { responsive: true }
    });

    const regionChart = new Chart(document.getElementById('regionChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($parRegion->pluck('region')) !!},
            datasets: [{
                label: 'Structures',
                data: {!! json_encode($parRegion->pluck('total')) !!},
                backgroundColor: 'rgba(255, 193, 7, 0.6)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 1
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    const provinceChart = new Chart(document.getElementById('provinceChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($parProvince->pluck('province')) !!},
            datasets: [{
                label: 'Structures',
                data: {!! json_encode($parProvince->pluck('total')) !!},
                backgroundColor: 'rgba(13, 110, 253, 1)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            scales: { x: { beginAtZero: true } }
        }
    });

    // Zone d’intervention
const zoneInterventionChart = new Chart(document.getElementById('zoneInterventionChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($parZone->pluck('zone_intervention')) !!},
        datasets: [{
            label: 'Structures',
            data: {!! json_encode($parZone->pluck('total')) !!},
                backgroundColor: 'rgba(13, 110, 253, 1)',
                borderColor: 'rgba(13, 110, 253, 1)',
            borderWidth: 1
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});

// Domaine d’intervention
const domaineInterventionChart = new Chart(document.getElementById('domaineInterventionChart'), {
    type: 'pie',
    data: {
        labels: {!! json_encode($parDomaine->pluck('nom_domaine')) !!},
        datasets: [{
            label: 'Structures',
            data: {!! json_encode($parDomaine->pluck('total')) !!},
            backgroundColor: [
                '#002675', '#f3b202', '#b0baca', '#474239', '#8d835f', '#474239', '#c47904'
            ],
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

</script>
@endpush
