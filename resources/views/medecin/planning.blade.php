<x-app-layout>
    <div class="min-h-screen bg-[#f8fafc] py-10 px-5 font-sans">
        <div class="max-w-[1200px] mx-auto">
            
            <!-- En-tête de la page -->
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-[#0a0a1a] m-0">Mon planning</h1>
                <p class="text-[#64748b] mt-1">Consultez votre agenda et vos consultations</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-6 items-start">
                
                <!-- Barre latérale (Sidebar) -->
                <aside class="flex flex-col gap-6">
                    
                    <!-- Carte Sélection de date -->
                    <div class="bg-white p-6 rounded-xl border border-[#f1f5f9] shadow-sm">
                        <h3 class="text-[0.95rem] font-bold text-[#1e293b] mb-4">Sélection de date</h3>
                        <form action="{{ route('planning') }}" method="GET" id="calendarForm">
                            <input type="date" 
                                name="date" 
                                value="{{ $dateSelect }}" 
                                class="w-full p-2.5 border border-[#f1f5f9] rounded-lg font-semibold text-[#1e293b] cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                                onchange="this.form.submit()">
                            
                            <div class="flex items-center gap-2 text-[0.75rem] text-[#64748b] mt-3">
                                <i class="fa-regular fa-calendar-check text-blue-500"></i>
                                <span>Vue du {{ \Carbon\Carbon::parse($dateSelect)->translatedFormat('d F Y') }}</span>
                            </div>

                            @if($dateSelect !== now()->format('Y-m-d'))
                                <a href="{{ route('planning') }}" class="block mt-3 text-[0.75rem] text-blue-500 underline hover:text-blue-700">
                                    Revenir à aujourd'hui
                                </a>
                            @endif
                        </form>
                    </div>

                    <!-- Carte Statistiques -->
                    <div class="bg-white p-6 rounded-xl border border-[#f1f5f9] shadow-sm">
                        <h3 class="text-[0.95rem] font-bold text-[#1e293b] mb-4">Statistiques ({{ \Carbon\Carbon::parse($dateSelect)->format('d/m') }})</h3>
                        
                        <div class="flex justify-between items-center p-3 rounded-lg mb-2 text-[0.8rem] bg-blue-50 text-blue-800">
                            <span>Rendez-vous</span>
                            <span class="font-bold text-[0.9rem]">{{ $disponibilites->whereNotNull('rendezVous')->count() }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center p-3 rounded-lg text-[0.8rem] bg-gray-100 text-[#64748b]">
                            <span>Libres</span>
                            <span class="font-bold text-[0.9rem]">{{ $disponibilites->whereNull('rendezVous')->count() }}</span>
                        </div>
                    </div>
                </aside>

                <!-- Zone principale du planning -->
                <main class="bg-white rounded-[20px] border border-[#f1f5f9] p-8 shadow-sm">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-[#0a0a1a] capitalize">{{ \Carbon\Carbon::parse($dateSelect)->translatedFormat('l d F Y') }}</h2>
                        <p class="text-sm text-[#64748b]">
                            @if($dateSelect == now()->format('Y-m-d'))
                                Vos consultations d'aujourd'hui
                            @else
                                Consultations prévues pour cette date
                            @endif
                        </p>
                    </div>

                    <div class="flex flex-col gap-3">
                        @forelse($disponibilites as $dispo)
                            <div class="grid grid-cols-1 sm:grid-cols-[100px_1fr_120px] items-center p-4 border border-[#f1f5f9] rounded-xl transition-all hover:border-slate-300 hover:bg-slate-50 group">
                                
                                <!-- Heure -->
                                <div class="font-bold text-[#1e293b] text-[0.9rem] flex items-center gap-2 mb-2 sm:mb-0">
                                    <i class="fa-regular fa-clock text-slate-400 group-hover:text-blue-500 transition-colors"></i>
                                    {{ \Carbon\Carbon::parse($dispo->heureDebut)->format('H:i') }}
                                </div>
                                
                                <!-- Info Patient / Créneau -->
                                <div class="text-[0.9rem] text-[#64748b] mb-2 sm:mb-0">
                                    @if($dispo->rendezVous)
                                        <span class="font-bold text-[#1e293b]">
                                            {{ $dispo->rendezVous->patient->user->name }}
                                        </span>
                                        <br>
                                        <small class="text-xs uppercase tracking-tight opacity-75">Motif : {{ $dispo->rendezVous->motif ?? 'Consultation' }}</small>
                                    @else
                                        <span class="text-slate-300 italic">Créneau disponible</span>
                                    @endif
                                </div>

                                <!-- Badge Statut -->
                                <div class="sm:text-right">
                                    @if($dispo->rendezVous)
                                        <span class="inline-block px-2.5 py-1 rounded-md text-[0.7rem] font-extrabold uppercase bg-blue-500 text-white shadow-sm">
                                            {{ $dispo->rendezVous->statut }}
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-md text-[0.7rem] font-extrabold uppercase bg-slate-100 text-slate-400">
                                            Libre
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <!-- État vide -->
                            <div class="text-center py-10 text-[#64748b] border-2 border-dashed border-[#f1f5f9] rounded-xl">
                                <i class="fa-regular fa-calendar-xmark text-4xl mb-3 opacity-30 block mx-auto"></i>
                                <p class="font-medium">Aucune disponibilité enregistrée pour cette date.</p>
                                <p class="text-xs mt-1">Veuillez choisir une autre date ou ajouter des créneaux.</p>
                            </div>
                        @endforelse
                    </div>
                </main>

            </div>
        </div>
    </div>
</x-app-layout>