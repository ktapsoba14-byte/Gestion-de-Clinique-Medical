<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouveau RDV Manuel</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto bg-white p-8 shadow-sm sm:rounded-lg">
            <form action="{{ route('secretaire.ajouter_manuel') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label>Patient</label>
                    <select name="patient_id" class="w-full" required>
                        <option value="">-- Choisir un patient --</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->user->last_name }} {{ $patient->user->first_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label>Médecin</label>
                    <select name="medecin_id" id="medecin_select" class="w-full" required>
                        <option value="">-- Choisir un médecin --</option>
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id }}">Dr. {{ $medecin->user->last_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
           z         <label>Créneau disponible</label>
                    <select name="disponibilite_id" id="dispo_select" class="w-full" required>
                        <option value="">-- Sélectionnez d'abord un médecin --</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label>Motif</label>
                    <textarea name="motif" class="w-full" rows="2"></textarea>
                </div>

                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded">Enregistrer le RDV</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('medecin_select').addEventListener('change', function() {
            const medecinId = this.value;
            const dispoSelect = document.getElementById('dispo_select');
            
            dispoSelect.innerHTML = '<option>Chargement...</option>';

            fetch(`/api/medecins/${medecinId}/dispos`)
                .then(res => res.json())
                .then(data => {
                    dispoSelect.innerHTML = '<option value="">-- Choisir un créneau --</option>';
                    data.forEach(dispo => {
                        dispoSelect.innerHTML += `<option value="${dispo.id}">${dispo.jour} à ${dispo.heureDebut}</option>`;
                    });
                });
        });
    </script>
</x-app-layout>