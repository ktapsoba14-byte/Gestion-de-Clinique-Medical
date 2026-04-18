<x-app-layout>
    <div class="min-h-screen bg-[#fcfcfc] py-12 px-6 font-sans">
        <div class="max-w-6xl mx-auto">
            <div class="mb-10">
                <h1 class="text-3xl font-bold text-slate-800">Bonjour, {{ Auth::user()->name }}</h1>
                <p class="text-slate-500 mt-1">Bienvenue sur votre espace patient</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between h-40">
                    <div class="flex justify-between items-start">
                        <h3 class="text-sm font-semibold text-slate-700">Rendez-vous à venir</h3>
                        <i class="fa-regular fa-calendar text-blue-500 text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">{{ $countAvenir }}</h1>
                        <p class="text-xs text-slate-400 mt-1">Consultations programmées</p>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between h-40">
                    <div class="flex justify-between items-start">
                        <h3 class="text-sm font-semibold text-slate-700">Aujourd'hui</h3>
                        <i class="fa-regular fa-clock text-green-500 text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">{{ $countAujourdhui }}</h1>
                        <p class="text-xs text-slate-400 mt-1">Rendez-vous du jour</p>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between h-40">
                    <div class="flex justify-between items-start">
                        <h3 class="text-sm font-semibold text-slate-700">Consultations</h3>
                        <i class="fa-regular fa-user text-purple-500 text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">{{ $countTotal }}</h1>
                        <p class="text-xs text-slate-400 mt-1">Total des rendez-vous</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm mb-8">
                <h2 class="text-lg font-bold text-slate-800">Actions rapides</h2>
                <p class="text-sm text-slate-400 mb-6">Gérez vos rendez-vous médicaux</p>
                <div class="flex flex-wrap gap-4">
                    <a href="#" class="inline-flex items-center gap-2 bg-[#0a0a1a] hover:bg-black text-white px-6 py-3 rounded-xl font-medium text-sm transition-all">
                        <i class="fa-regular fa-calendar-plus"></i> Prendre un rendez-vous
                    </a>
                    <a href="#" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 px-6 py-3 rounded-xl font-medium text-sm transition-all">
                        <i class="fa-regular fa-clock"></i> Voir tous mes rendez-vous
                    </a>
                </div>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm min-h-[400px]">
                <h2 class="text-lg font-bold text-slate-800">Rendez-vous Prochains</h2>
                <p class="text-sm text-slate-400 mb-6">Vos consultations à venir</p>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="bg-slate-50 p-6 rounded-full mb-4">
                        <i class="fa-regular fa-clock text-slate-300 text-5xl"></i>
                    </div>
                    <p class="text-slate-500 font-medium">Aucun rendez-vous à venir</p>
                    <a href="#" class="mt-4 text-slate-900 font-bold text-sm hover:underline decoration-2 underline-offset-4">
                        Prendre un rendez-vous
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>