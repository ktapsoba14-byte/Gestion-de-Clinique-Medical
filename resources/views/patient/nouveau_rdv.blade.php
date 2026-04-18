<x-app-layout>
    <div class="max-w-[700px] mx-auto my-10 px-5 font-sans">
        <div class="bg-white p-10 rounded-[20px] border border-gray-200 shadow-sm">
            <div class="mb-[30px]">
                <h1 class="text-2xl font-extrabold text-[#0a0a1a] m-0">Prendre un rendez-vous</h1>
                <p class="text-gray-500 text-[0.9rem] mt-[5px]">Complétez les informations pour valider votre consultation.</p>
            </div>
            <form action="{{ route('enregistrer_RDV') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label class="block text-[0.85rem] font-semibold text-gray-800 mb-2">Service médical</label>
                    <select name="service_id" id="service_select" 
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-[0.95rem] transition-all bg-[#fcfcfc] focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 focus:bg-white" 
                        required>
                        <option value="">-- Sélectionnez un service --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->nomService }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-5">
                    <label class="block text-[0.85rem] font-semibold text-gray-800 mb-2">Médecin spécialisé</label>
                    <select name="medecin_id" id="medecin_select" 
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-[0.95rem] transition-all bg-[#fcfcfc] focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 focus:bg-white disabled:opacity-50" 
                        required disabled>
                        <option value="">Choisissez d'abord un service</option>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="block text-[0.85rem] font-semibold text-gray-800 mb-2">Choisir un créneau disponible</label>
                    <div id="dispo_container" class="grid grid-cols-[repeat(auto-fill,minmax(120px,1fr))] gap-3 mt-[10px]">
                        <p class="col-span-full text-gray-500 text-[0.85rem]">
                            Veuillez sélectionner un médecin pour voir ses disponibilités.
                        </p>
                    </div>
                </div>
                <div class="mb-5">
                    <label class="block text-[0.85rem] font-semibold text-gray-800 mb-2">Motif de la consultation</label>
                    <textarea name="motif" 
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-[0.95rem] transition-all bg-[#fcfcfc] focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 focus:bg-white" 
                        rows="3" placeholder="Décrivez brièvement l'objet de votre visite..."></textarea>
                </div>
                <button type="submit" 
                    class="w-full bg-[#0a0a1a] text-white py-[14px] rounded-xl border-none font-bold text-base cursor-pointer mt-5 transition-all active:scale-[0.98] hover:opacity-90">
                    Confirmer le rendez-vous
                </button>
            </form>
        </div>
    </div>
    <script>
        const serviceSelect = document.getElementById('service_select');
        const medecinSelect = document.getElementById('medecin_select');
        const dispoContainer = document.getElementById('dispo_container');
        function updateSelectedDispo() {
            document.querySelectorAll('.dispo-item').forEach(item => {
                item.addEventListener('click', function() {
                    document.querySelectorAll('.dispo-item').forEach(i => {
                        i.classList.remove('bg-[#0a0a1a]', 'border-[#0a0a1a]', 'text-white');
                        i.classList.add('bg-white', 'border-gray-200', 'text-gray-800');
                    });
                    this.classList.add('bg-[#0a0a1a]', 'border-[#0a0a1a]', 'text-white');
                    this.classList.remove('bg-white', 'border-gray-200', 'text-gray-800');
                });
            });
        }
        serviceSelect.addEventListener('change', async function() {
            const serviceId = this.value;
            medecinSelect.innerHTML = '<option value="">Chargement...</option>';
            medecinSelect.disabled = true;
            dispoContainer.innerHTML = '<p>...</p>';
            if (!serviceId) return;
            try {
                const response = await fetch(`/api/services/${serviceId}/medecins`);
                const data = await response.json();
                medecinSelect.innerHTML = '<option value="">-- Choisir un médecin --</option>';
                data.forEach(medecin => {
                    medecinSelect.innerHTML += `<option value="${medecin.id}">Dr. ${medecin.user.last_name}</option>`;
                });
                medecinSelect.disabled = false;
            } catch (error) {
                medecinSelect.innerHTML = '<option value="">Erreur de chargement</option>';
            }
        });
        medecinSelect.addEventListener('change', async function() {
            const medecinId = this.value;
            dispoContainer.innerHTML = '<p class="text-[0.85rem] text-blue-500 italic">Recherche des disponibilités...</p>';
            if (!medecinId) return;
            try {
                const response = await fetch(`/api/medecins/${medecinId}/dispos`);
                const data = await response.json();
                dispoContainer.innerHTML = '';
                if (data.length === 0) {
                    dispoContainer.innerHTML = '<p class="col-span-full text-red-500">Aucun créneau disponible.</p>';
                    return;
                }
                data.forEach(dispo => {
                    dispoContainer.innerHTML += `
                        <label class="dispo-item relative cursor-pointer border border-gray-200 p-3 rounded-xl text-center transition-all hover:border-blue-500 hover:bg-blue-50">
                            <input type="radio" name="disponibilite_id" value="${dispo.id}" class="absolute opacity-0 w-0 h-0" required>
                            <span class="block text-[0.7rem] font-bold uppercase mb-1 opacity-80">${dispo.jour}</span>
                            <span class="block text-[0.95rem] font-semibold">${dispo.heureDebut}</span>
                        </label>
                    `;
                });
                updateSelectedDispo();
            } catch (error) {
                dispoContainer.innerHTML = '<p>Erreur lors de la récupération.</p>';
            }
        });
    </script>
</x-app-layout>