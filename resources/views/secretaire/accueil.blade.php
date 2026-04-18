<x-app-layout>
    <div class="min-h-screen bg-[#f8fafc] py-10 px-5 font-sans">
        <div class="max-w-[1200px] mx-auto">
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-[#0a0a1a] m-0">Tableau de bord - Secrétariat</h1>
                <p class="text-[#64748b] mt-1">Bienvenue, {{ Auth::user()->name }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="bg-white p-6 rounded-xl border border-[#f1f5f9] shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-[0.85rem] font-semibold text-[#1e293b]">Aujourd'hui</span>
                        <i class="fa-regular fa-calendar text-blue-500 text-lg"></i>
                    </div>
                    <span class="text-3xl font-extrabold text-[#0a0a1a] block">0</span>
                    <span class="text-[0.75rem] text-[#64748b] mt-1 block">RDV du jour</span>
                </div>
                <div class="bg-white p-6 rounded-xl border border-[#f1f5f9] shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-[0.85rem] font-semibold text-[#1e293b]">À venir</span>
                        <i class="fa-regular fa-clock text-green-500 text-lg"></i>
                    </div>
                    <span class="text-3xl font-extrabold text-[#0a0a1a] block">0</span>
                    <span class="text-[0.75rem] text-[#64748b] mt-1 block">RDV programmés</span>
                </div>
                <div class="bg-white p-6 rounded-xl border border-[#f1f5f9] shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-[0.85rem] font-semibold text-[#1e293b]">Médecins</span>
                        <i class="fa-solid fa-user-doctor text-purple-500 text-lg"></i>
                    </div>
                    <span class="text-3xl font-extrabold text-[#0a0a1a] block">5</span>
                    <span class="text-[0.75rem] text-[#64748b] mt-1 block">Praticiens actifs</span>
                </div>
                <div class="bg-white p-6 rounded-xl border border-[#f1f5f9] shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-[0.85rem] font-semibold text-[#1e293b]">Les patients</span>
                        <i class="fa-solid fa-users text-orange-500 text-lg"></i>
                    </div>
                    <span class="text-3xl font-extrabold text-[#0a0a1a] block">5</span>
                    <span class="text-[0.75rem] text-[#64748b] mt-1 block">Patients enregistrés</span>
                </div>
            </div>
            <div class="bg-white p-7 rounded-[20px] border border-[#f1f5f9] shadow-sm mb-8">
                <h2 class="text-lg font-bold text-[#0a0a1a]">Actions rapides</h2>
                <p class="text-[0.85rem] text-[#64748b] mb-5">Gestion des rendez-vous et du planning</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{route('planningsecretaire')}}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-[0.9rem] font-semibold bg-[#0a0a1a] text-white hover:opacity-90 transition-all hover:-translate-y-0.5">
                        <i class="fa-regular fa-calendar"></i> Voir le calendrier
                    </a>
                    <a href="{{route('rdv_gestion')}}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-[0.9rem] font-semibold bg-white text-[#1e293b] border border-slate-200 hover:bg-slate-50 transition-all hover:-translate-y-0.5">
                        <i class="fa-regular fa-clock"></i> Gérer les rendez-vous
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-7 rounded-[20px] border border-[#f1f5f9] shadow-sm">
                    <h2 class="text-lg font-bold text-[#0a0a1a]">Rendez-vous d'aujourd'hui</h2>
                    <p class="text-[0.85rem] text-[#64748b] mb-5">Planification du {{ now()->format('d/m/Y') }}</p>
                    <div class="py-16 text-center text-[#64748b]">
                        <i class="fa-regular fa-calendar-check text-5xl mb-4 opacity-25 block mx-auto"></i>
                        <p class="font-medium">Aucun rendez-vous aujourd'hui</p>
                    </div>
                </div>
                <div class="bg-white p-7 rounded-[20px] border border-[#f1f5f9] shadow-sm">
                    <h2 class="text-lg font-bold text-[#0a0a1a]">Derniers rendez-vous créés</h2>
                    <p class="text-[0.85rem] text-[#64748b] mb-5">Activité récente</p>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-4 border border-[#f1f5f9] rounded-xl hover:bg-slate-50 transition-colors group">
                            <div>
                                <div class="font-bold text-[#1e293b] group-hover:text-blue-600 transition-colors">Antoine Lefebvre</div>
                                <div class="text-[0.8rem] text-[#64748b]">Dr Claire Bernard</div>
                                <div class="text-[0.8rem] text-[#64748b]">5 mars 2026 à 15h00</div>
                            </div>
                            <span class="bg-blue-500 text-white text-[0.7rem] px-2 py-1 rounded-md font-bold tracking-wider uppercase">PROGRAMMÉ</span>
                        </div>

                        <div class="flex justify-between items-center p-4 border border-[#f1f5f9] rounded-xl hover:bg-slate-50 transition-colors group">
                            <div>
                                <div class="font-bold text-[#1e293b] group-hover:text-blue-600 transition-colors">Lucas Mercier</div>
                                <div class="text-[0.8rem] text-[#64748b]">Docteur Marie Laurent</div>
                                <div class="text-[0.8rem] text-[#64748b]">3 mars 2026 à 11h00</div>
                            </div>
                            <span class="bg-blue-500 text-white text-[0.7rem] px-2 py-1 rounded-md font-bold tracking-wider uppercase">PROGRAMMÉ</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>