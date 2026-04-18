<x-app-layout>
    <div class="min-h-screen bg-[#f8fafc] py-10 px-5 font-sans">
        <div class="max-w-[1100px] mx-auto">
            
            <!-- Grille des statistiques -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Aujourd'hui -->
                <div class="bg-white p-6 rounded-2xl border border-[#f1f5f9] shadow-sm flex flex-col justify-between transition-transform duration-200 hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-[0.85rem] font-semibold text-[#64748b] uppercase tracking-wider">Aujourd'hui</h3>
                        <div class="p-2.5 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                    </div>
                    <h1 class="text-3xl font-extrabold text-[#1e293b] m-0">0</h1>
                    <div class="text-[0.75rem] text-[#64748b] mt-2">Consultations du jour</div>
                </div>

                <!-- Cette semaine -->
                <div class="bg-white p-6 rounded-2xl border border-[#f1f5f9] shadow-sm flex flex-col justify-between transition-transform duration-200 hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-[0.85rem] font-semibold text-[#64748b] uppercase tracking-wider">Cette semaine</h3>
                        <div class="p-2.5 rounded-xl bg-green-50 text-green-500 flex items-center justify-center">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                    </div>
                    <h1 class="text-3xl font-extrabold text-[#1e293b] m-0">0</h1>
                    <div class="text-[0.75rem] text-[#64748b] mt-2">Rendez-vous programmés</div>
                </div>

                <!-- Patients -->
                <div class="bg-white p-6 rounded-2xl border border-[#f1f5f9] shadow-sm flex flex-col justify-between transition-transform duration-200 hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-[0.85rem] font-semibold text-[#64748b] uppercase tracking-wider">Patients</h3>
                        <div class="p-2.5 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center">
                            <i class="fa-regular fa-user"></i>
                        </div>
                    </div>
                    <h1 class="text-3xl font-extrabold text-[#1e293b] m-0">0</h1>
                    <div class="text-[0.75rem] text-[#64748b] mt-2">Patients différents</div>
                </div>

                <!-- À venir -->
                <div class="bg-white p-6 rounded-2xl border border-[#f1f5f9] shadow-sm flex flex-col justify-between transition-transform duration-200 hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-[0.85rem] font-semibold text-[#64748b] uppercase tracking-wider">À venir</h3>
                        <div class="p-2.5 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center">
                            <i class="fa-regular fa-user"></i>
                        </div>
                    </div>
                    <h1 class="text-3xl font-extrabold text-[#1e293b] m-0">0</h1>
                    <div class="text-[0.75rem] text-[#64748b] mt-2">Prochaines consultations</div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="bg-white p-8 px-10 rounded-2xl border border-[#f1f5f9] shadow-sm mb-8">
                <h2 class="text-xl font-bold text-[#1e293b] mb-2">Actions rapides</h2>
                <p class="text-[0.9rem] text-[#64748b] mb-6">Gérez vos rendez-vous médicaux en toute simplicité.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{route('planning')}}" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-xl font-semibold text-[0.95rem] bg-[#0a0a1a] text-white border border-[#0a0a1a] transition-all hover:bg-black">
                        <i class="fa-solid fa-plus"></i> Voir mon planning
                    </a>
                    <a href="{{route('patients')}}" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-xl font-semibold text-[0.95rem] bg-white text-[#1e293b] border border-slate-200 transition-all hover:bg-slate-50">
                        <i class="fa-regular fa-eye"></i> Mes patients
                    </a>
                </div>
            </div>

            <!-- Planning et Prochains RDV -->
            <div class="flex flex-col lg:flex-row gap-6">
                
                <!-- Planning d'aujourd'hui -->
                <div class="flex-1 bg-white p-8 px-10 rounded-2xl border border-[#f1f5f9] shadow-sm">
                    <h2 class="text-xl font-bold text-[#1e293b] mb-2">Planning d'aujourd'hui</h2>
                    <p class="text-[0.9rem] text-[#64748b] mb-6">Dimanche 29 mars 2026</p>
                    <div class="flex flex-col items-center justify-center py-12 border-2 border-dashed border-[#f1f5f9] rounded-2xl text-center">
                        <div class="text-5xl text-slate-300 mb-4">
                            <i class="fa-regular fa-calendar-xmark"></i>
                        </div>
                        <p class="font-medium text-[#64748b]">Aucun rendez-vous aujourd'hui</p>
                    </div>
                </div>

                <!-- Prochains rendez-vous -->
                <div class="flex-1 bg-white p-8 px-10 rounded-2xl border border-[#f1f5f9] shadow-sm">
                    <h2 class="text-xl font-bold text-[#1e293b] mb-2">Prochains rendez-vous</h2>
                    <p class="text-[0.9rem] text-[#64748b] mb-6">Consultations à venir</p>
                    <div class="flex flex-col items-center justify-center py-12 border-2 border-dashed border-[#f1f5f9] rounded-2xl text-center">
                        <div class="text-5xl text-slate-300 mb-4">
                            <i class="fa-regular fa-calendar-xmark"></i>
                        </div>
                        <p class="font-medium text-[#64748b]">Aucune consultations à venir</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>