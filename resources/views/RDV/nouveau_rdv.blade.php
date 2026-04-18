<x-app-layout>
    <style>
        :root {
            --primary: #0a0a1a;
            --accent: #3b82f6;
            --bg-body: #f9fafb;
            --border: #e5e7eb;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --radius: 12px;
        }

        .booking-container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
            font-family: 'Inter', sans-serif;
        }

        .form-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .form-header { margin-bottom: 30px; }
        .form-header h1 { font-size: 1.5rem; font-weight: 800; color: var(--primary); margin: 0; }
        .form-header p { color: var(--text-muted); font-size: 0.9rem; margin-top: 5px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 8px; }

        /* Style des Select et Inputs */
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 0.95rem;
            transition: all 0.2s;
            background-color: #fcfcfc;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background-color: #fff;
        }

        /* Grille des disponibilités */
        .dispo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 10px;
        }

        .dispo-item {
            position: relative;
            cursor: pointer;
            border: 1px solid var(--border);
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.2s;
        }

        /* Masquer le bouton radio réel */
        .dispo-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0; height: 0;
        }

        .dispo-item:hover { border-color: var(--accent); background: #eff6ff; }

        /* Style quand coché */
        .dispo-item.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .dispo-item span { display: block; }
        .dispo-day { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; opacity: 0.8; }
        .dispo-time { font-size: 0.95rem; font-weight: 600; }

        /* Bouton Submit */
        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 14px;
            border-radius: var(--radius);
            border: none;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
            transition: transform 0.1s, opacity 0.2s;
        }
        .btn-submit:hover { opacity: 0.9; }
        .btn-submit:active { transform: scale(0.98); }

        .loading-text { font-size: 0.85rem; color: var(--accent); font-style: italic; }
    </style>

    <div class="booking-container">
        <div class="form-card">
            <div class="form-header">
                <h1>Prendre un rendez-vous</h1>
                <p>Complétez les informations pour valider votre consultation.</p>
            </div>

            <form action="{{ route('enregistrer_RDV') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>Service médical</label>
                    <select name="service_id" id="service_select" class="form-control" required>
                        <option value="">-- Sélectionnez un service --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->nomService }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Médecin spécialisé</label>
                    <select name="medecin_id" id="medecin_select" class="form-control" required disabled>
                        <option value="">Choisissez d'abord un service</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Choisir un créneau disponible</label>
                    <div id="dispo_container" class="dispo-grid">
                        <p style="grid-column: 1/-1; color: var(--text-muted); font-size: 0.85rem;">
                            Veuillez sélectionner un médecin pour voir ses disponibilités.
                        </p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Motif de la consultation</label>
                    <textarea name="motif" class="form-control" rows="3" placeholder="Décrivez brièvement l'objet de votre visite..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Confirmer le rendez-vous</button>
            </form>
        </div>
    </div>

    <script>
        const serviceSelect = document.getElementById('service_select');
        const medecinSelect = document.getElementById('medecin_select');
        const dispoContainer = document.getElementById('dispo_container');

        // Fonction pour gérer l'apparence des créneaux sélectionnés
        function updateSelectedDispo() {
            document.querySelectorAll('.dispo-item').forEach(item => {
                item.addEventListener('click', function() {
                    document.querySelectorAll('.dispo-item').forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        }

        // 1. Chargement des médecins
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

        // 2. Chargement des disponibilités
        medecinSelect.addEventListener('change', async function() {
            const medecinId = this.value;
            dispoContainer.innerHTML = '<p class="loading-text">Recherche des disponibilités...</p>';

            if (!medecinId) return;

            try {
                const response = await fetch(`/api/medecins/${medecinId}/dispos`);
                const data = await response.json();
                
                dispoContainer.innerHTML = '';
                if (data.length === 0) {
                    dispoContainer.innerHTML = '<p style="grid-column: 1/-1; color: #ef4444;">Aucun créneau disponible pour ce médecin.</p>';
                    return;
                }

                data.forEach(dispo => {
                    dispoContainer.innerHTML += `
                        <label class="dispo-item">
                            <input type="radio" name="disponibilite_id" value="${dispo.id}" required>
                            <span class="dispo-day">${dispo.jour}</span>
                            <span class="dispo-time">${dispo.heureDebut}</span>
                        </label>
                    `;
                });
                updateSelectedDispo();
            } catch (error) {
                dispoContainer.innerHTML = '<p>Erreur lors de la récupération des créneaux.</p>';
            }
        });
    </script>
</x-app-layout>