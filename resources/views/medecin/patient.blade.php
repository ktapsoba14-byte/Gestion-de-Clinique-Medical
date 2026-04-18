<x-app-layout>
    <div class="min-h-screen bg-[#f8fafc] py-10 px-5 font-sans">
        <!-- En-tête du contenu -->
        <div class="max-w-[1000px] mx-auto mb-8 text-left">
            <h1 class="text-3xl font-extrabold text-[#0f172a] m-0">Mes patients</h1>
            <p class="text-[#64748b] mt-1">Vue d'ensemble de vos patients et leur historique</p>
        </div>

        <!-- Carte principale -->
        <div class="max-w-[1000px] mx-auto bg-white rounded-2xl border border-[#f1f5f9] p-8 shadow-sm">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-[#0f172a]">Liste des patients</h2>
                <p class="text-xs text-[#64748b] font-normal uppercase tracking-wider mt-1">
                    {{ $patients->count() }} patient(s) au total
                </p>
            </div>

            <!-- Barre de recherche -->
            <div class="relative mb-8">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#64748b]">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" 
                    placeholder="Rechercher un patient par nom ou email..." 
                    class="w-full pl-11 pr-4 py-3 bg-[#fcfcfd] border border-[#f1f5f9] rounded-xl text-sm transition-all focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500">
            </div>

            <!-- Liste des patients -->
            <div class="space-y-5">
                @forelse($patients as $patient)
                    <div class="group border border-[#f1f5f9] rounded-2xl p-6 transition-all hover:shadow-md hover:border-slate-300">
                        
                        <!-- Top Patient -->
                        <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center text-xl transition-transform group-hover:scale-110">
                                    <i class="fa-regular fa-user"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-[#0f172a] m-0 leading-tight">
                                        {{ $patient->user->nom }} {{ $patient->user->prenom }}
                                    </h4>
                                    <p class="text-sm text-[#64748b] m-0">{{ $patient->user->email }}</p>
                                    <p class="text-xs font-semibold text-slate-400 mt-0.5 tracking-tight">{{ $patient->telephone }}</p>
                                </div>
                            </div>
                            <div class="bg-[#f8fafc] px-3 py-1.5 rounded-full text-xs font-bold border border-[#f1f5f9] text-[#1e293b] flex items-center gap-2">
                                <i class="fa-regular fa-calendar text-blue-500"></i> 
                                {{ $patient->rendez_vous_count ?? $patient->rendezVous->count() }} RDV
                            </div>
                        </div>

                        <!-- Grille de statistiques -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                            <div class="bg-green-50 text-green-800 p-4 rounded-xl text-center">
                                <span class="block text-2xl font-extrabold leading-none">{{ $patient->nb_termines }}</span>
                                <span class="text-[0.65rem] font-bold uppercase tracking-widest opacity-80">Terminées</span>
                            </div>
                            <div class="bg-blue-50 text-blue-800 p-4 rounded-xl text-center">
                                <span class="block text-2xl font-extrabold leading-none">{{ $patient->nb_programmes }}</span>
                                <span class="text-[0.65rem] font-bold uppercase tracking-widest opacity-80">Programmés</span>
                            </div>
                            <div class="bg-purple-50 text-purple-800 p-4 rounded-xl text-center">
                                <span class="block text-2xl font-extrabold leading-none">
                                    {{ $patient->derniere_visite ? $patient->derniere_visite->dateHeure->format('d M') : 'N/A' }}
                                </span>
                                <span class="text-[0.65rem] font-bold uppercase tracking-widest opacity-80">Dernière visite</span>
                            </div>
                        </div>

                        <!-- Historique récent -->
                        <div class="border-t border-[#f1f5f9] pt-4">
                            <p class="text-sm font-bold text-[#0f172a] mb-3">Dernière activité :</p>
                            @foreach($patient->rendezVous->take(1) as $rdv)
                                <div class="flex justify-between items-center text-sm text-[#64748b]">
                                    <span class="flex items-center gap-2">
                                        <i class="fa-regular fa-clock opacity-50"></i> 
                                        {{ \Carbon\Carbon::parse($rdv->dateHeure)->translatedFormat('d M Y - H:i') }}
                                    </span>
                                    <span class="bg-blue-600 text-white text-[0.65rem] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">
                                        {{ $rdv->statut }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <i class="fa-regular fa-face-frown text-4xl text-slate-200 mb-3 block"></i>
                        <p class="text-[#64748b] font-medium">Aucun patient trouvé dans votre base.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>