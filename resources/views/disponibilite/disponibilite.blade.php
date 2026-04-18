<x-app-layout>
    <div class="min-h-[80vh] flex justify-center items-center p-5 bg-[#f1f5f9] font-sans">
        <div class="w-full max-w-[500px] bg-white p-10 rounded-2xl shadow-lg border border-slate-200">
            
            <!-- Header de la carte -->
            <div class="mb-[30px] text-center">
                <h2 class="text-[#0f172a] text-2xl font-bold mb-2">Nouvelle Disponibilité</h2>
                <p class="text-[#64748b] text-[0.9rem]">Configurez votre prochain créneau de consultation</p>
            </div>

            <form action="{{ route('enregistrer_dispo') }}" method="POST">
                @csrf
                {{-- Liaison automatique au médecin connecté --}}
                <input type="hidden" name="medecin_id" value="{{ Auth::user()->medecin->id ?? '' }}">

                <!-- Date -->
                <div class="mb-5">
                    <label for="jour" class="block text-[0.85rem] font-semibold text-[#0f172a] mb-2">Date</label>
                    <input type="date" name="jour" id="jour" required
                        class="w-full px-[15px] py-3 border border-slate-200 rounded-lg text-base text-[#0f172a] transition-all focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>

                <!-- Ligne Heures -->
                <div class="flex flex-col sm:flex-row gap-4 sm:gap-[15px] mb-5">
                    <div class="flex-1">
                        <label for="heureDebut" class="block text-[0.85rem] font-semibold text-[#0f172a] mb-2">Heure de début</label>
                        <input type="time" name="heureDebut" id="heureDebut" required
                            class="w-full px-[15px] py-3 border border-slate-200 rounded-lg text-base text-[#0f172a] transition-all focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>

                    <div class="flex-1">
                        <label for="heureFin" class="block text-[0.85rem] font-semibold text-[#0f172a] mb-2">Heure de fin</label>
                        <input type="time" name="heureFin" id="heureFin" required
                            class="w-full px-[15px] py-3 border border-slate-200 rounded-lg text-base text-[#0f172a] transition-all focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>

                <!-- Bouton Submit -->
                <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white p-[14px] rounded-lg text-base font-bold transition-colors mt-2 cursor-pointer shadow-md shadow-blue-200 active:scale-[0.98]">
                    Ajouter au calendrier
                </button>
                
                <!-- Lien retour -->
                <a href="{{ route('planning') }}" 
                    class="block text-center mt-5 text-[#64748b] text-[0.85rem] no-underline transition-colors hover:text-blue-600 hover:underline">
                    &larr; Retour à la liste
                </a>
            </form>
        </div>
    </div>
</x-app-layout>