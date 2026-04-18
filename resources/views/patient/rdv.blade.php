<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10 px-5 font-sans">
        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <div class="flex flex-wrap justify-between items-start gap-5 mb-8">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800 m-0">Mes rendez-vous</h2>
                        <p class="text-sm text-slate-400 mt-1">Historique de toutes vos consultations</p>
                    </div>
                    <a href="{{ route('nouveau_RDV') }}" class="inline-flex items-center bg-[#0a0a1a] text-white px-5 py-2.5 rounded-xl font-semibold text-sm transition-opacity hover:opacity-90">
                        <svg class="mr-2" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Nouveau RDV
                    </a>
                </div>
                <div class="flex gap-4 mb-8">
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" class="w-full pl-10 pr-4 py-2.5 bg-slate-100 border-transparent border rounded-xl outline-none focus:bg-white focus:border-slate-200 transition-all text-sm" placeholder="Rechercher par médecin ou motif...">
                    </div>
                    <div class="bg-slate-100 px-4 py-2.5 rounded-xl text-sm text-slate-500 flex items-center cursor-pointer hover:bg-slate-200 transition-colors">
                        <svg class="mr-2" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Tous les statuts
                    </div>
                </div>
                <div class="grid gap-4">
                    @forelse($mesRdv as $rdv)
                        <div class="border border-slate-100 rounded-xl p-5 transition-colors hover:border-slate-300 group">
                            <div class="flex justify-between mb-3">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800 m-0">Dr. {{ $rdv->medecin->user->name ?? $rdv->medecin->user->last_name }}</h3>
                                    <span class="text-sm text-slate-400 font-medium">
                                        {{ \Carbon\Carbon::parse($rdv->dateHeure)->translatedFormat('l j F Y') }}
                                    </span>
                                </div>
                                <span class="h-fit bg-blue-500 text-white px-3 py-1 rounded-md text-[0.75rem] font-bold uppercase tracking-wide">
                                    {{ $rdv->statut }}
                                </span>
                            </div>
                            <div class="flex gap-6 text-sm text-slate-400">
                                <div class="flex items-center gap-2">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ \Carbon\Carbon::parse($rdv->dateHeure)->format('H:i') }} (30 min)
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    {{ $rdv->medecin->service->nomService }}
                                </div>
                            </div>
                            @if($rdv->remarques)
                                <div class="mt-4 bg-blue-50 p-3 rounded-lg border border-blue-100 flex items-center text-sm">
                                    <span class="font-bold text-blue-800 uppercase text-[0.7rem] mr-2">Remarques :</span>
                                    <span class="text-blue-900">{{ $rdv->remarques }}</span>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-10 text-slate-400">
                            Aucun rendez-vous trouvé.
                        </div>
                    @endforelse
                </div>
                <div class="mt-8 pt-6 border-t border-slate-100 text-sm text-slate-400">
                    {{ count($mesRdv) }} rendez-vous affiché(s) sur {{ count($mesRdv) }} au total
                </div>
            </div>
        </div>
    </div>
</x-app-layout>