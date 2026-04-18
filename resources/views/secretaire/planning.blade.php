<x-app-layout>
    <div class="flex flex-col lg:flex-row gap-6 p-4 sm:p-8 bg-[#f8fafc] min-h-[calc(100vh-64px)] font-sans">
        
        <!-- Sidebar -->
        <aside class="w-full lg:w-80 flex flex-col gap-5">
            
            <!-- Carte Date -->
            <div class="bg-white p-6 rounded-2xl border border-[#f1f5f9] shadow-sm">
                <h3 class="text-[0.95rem] font-bold text-[#1e293b] mb-4">Sélection de date</h3>
                <form action="{{ route('planningsecretaire') }}" method="GET" id="dateForm">
                    <input type="date" name="date" value="{{ $dateSelect }}" 
                        class="w-full p-2.5 border border-[#f1f5f9] rounded-lg text-sm mb-2 focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" 
                        onchange="document.getElementById('dateForm').submit()">
                </form>
                <p class="text-[0.8rem] text-[#64748b]">Choisissez une date pour voir le planning</p>
            </div>

            <!-- Carte Filtre -->
            <div class="bg-white p-6 rounded-2xl border border-[#f1f5f9] shadow-sm">
                <h3 class="text-[0.95rem] font-bold text-[#1e293b] mb-4">Filtrer par médecin</h3>
                <select class="w-full p-2.5 border border-[#f1f5f9] rounded-lg text-sm focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all">
                    <option value="">Tous les médecins</option>
                    @foreach($medecins as $medecin)
                        <option value="{{ $medecin->id }}">Dr. {{ $medecin->user->last_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Carte Stats -->
            <div class="bg-white p-6 rounded-2xl border border-[#f1f5f9] shadow-sm">
                <h3 class="text-[0.95rem] font-bold text-[#1e293b] mb-4">Statistiques du jour</h3>
                <div class="space-y-2">
                    <div class="flex justify-between py-2 text-[0.85rem] border-b border-[#f1f5f9]">
                        <span class="text-[#64748b]">RDV total :</span> 
                        <span class="font-bold text-[#1e293b]">{{ $disponibilites->whereNotNull('rendezVous')->count() }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-[0.85rem] border-b border-[#f1f5f9] border-none">
                        <span class="text-[#64748b]">Disponibles :</span> 
                        <span class="font-bold text-[#22c55e]">{{ $disponibilites->whereNull('rendezVous')->count() }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Contenu Principal -->
        <main class="flex-1 bg-white rounded-2xl border border-[#f1f5f9] p-6 sm:p-8 shadow-sm">
            
            <!-- Header du planning -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                <div>
                    <h2 class="text-xl font-extrabold text-[#0a0a1a]">
                        Planning du {{ \Carbon\Carbon::parse($dateSelect)->translatedFormat('l j F Y') }}
                    </h2>
                    <p class="text-[#64748b] text-sm mt-1">Visualisez et gérez le planning de la clinique</p>
                </div>
                <button class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-[#f1f5f9] rounded-lg text-sm font-semibold text-[#1e293b] hover:bg-slate-50 transition-colors shadow-sm">
                    <i class="fa-solid fa-file-export text-blue-500"></i> Exportateur
                </button>
            </div>

            <!-- Liste des créneaux -->
            <div class="flex flex-col gap-3 max-h-[650px] overflow-y-auto pr-2 custom-scrollbar">
                @forelse($disponibilites as $dispo)
                    @php $rdv = $dispo->rendezVous; @endphp

                    <div class="grid grid-cols-1 md:grid-cols-[100px_1fr_150px] items-center p-4 border border-[#f1f5f9] rounded-xl hover:border-blue-300 hover:bg-blue-50/30 transition-all group">
                        
                        <!-- Heure -->
                        <div class="text-sm font-bold text-[#1e293b] flex items-center">
                            <i class="fa-regular fa-clock mr-2 opacity-40 group-hover:text-blue-500 group-hover:opacity-100 transition-all"></i>
                            {{ \Carbon\Carbon::parse($dispo->heureDebut)->format('H:i') }}
                        </div>
                        
                        <!-- Info -->
                        <div class="text-sm py-2 md:py-0">
                            @if($rdv)
                                <span class="font-bold text-[#1e293b]">
                                    {{ $rdv->patient->user->first_name }} {{ $rdv->patient->user->last_name }}
                                </span>
                                <span class="mx-2 opacity-20 hidden md:inline">|</span>
                                <span class="font-semibold text-[#64748b]">Dr. {{ $dispo->medecin->user->last_name }}</span>
                                @if($rdv->motif)
                                    <br><small class="text-blue-500 font-medium">{{ $rdv->motif }}</small>
                                @endif
                            @else
                                <span class="text-[#22c55e] font-semibold">
                                    Créneau libre - Dr. {{ $dispo->medecin->user->last_name }}
                                </span>
                            @endif
                        </div>

                        <!-- Statut et Actions -->
                        <div class="flex items-center justify-start md:justify-end gap-3">
                            @if($rdv)
                                <span class="px-2.5 py-1 rounded-md text-[0.7rem] font-extrabold tracking-wider text-white shadow-sm {{ $rdv->statut == 'valide' ? 'bg-[#22c55e]' : 'bg-[#3b82f6]' }}">
                                    {{ strtoupper($rdv->statut) }}
                                </span>
                                
                                @if($rdv->statut == 'en_attente')
                                    <form action="{{ route('secretaire.valider', $rdv->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" title="Valider le rendez-vous" class="text-[#22c55e] hover:scale-110 transition-transform text-xl leading-none">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="px-2.5 py-1 rounded-md text-[0.7rem] font-extrabold tracking-wider bg-slate-100 text-slate-400">
                                    LIBRE
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <!-- État vide -->
                    <div class="text-center py-20 px-5 text-[#64748b]">
                        <i class="fa-regular fa-calendar-xmark text-4xl mb-4 opacity-20 block"></i>
                        <p class="font-medium">Aucune disponibilité enregistrée par les médecins pour cette date.</p>
                    </div>
                @endforelse
            </div>
        </main>
    </div>

    <!-- Optionnel : Style pour la barre de défilement -->
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
    </style>
</x-app-layout>