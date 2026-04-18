<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ajouter un Service</title>
    <!-- Script Tailwind via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-100 p-8">
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-extrabold text-slate-800">Nouveau Service</h1>
            <p class="text-slate-500 text-sm mt-2">Enregistrez une nouvelle spécialité ou unité de soin</p>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('enregistrer_service') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Nom du Service -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                    Nom du Service
                </label>
                <input type="text" name="nomService" 
                    placeholder="ex: Cardiologie" 
                    value="{{ old('nomService') }}" 
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all placeholder:text-slate-400 text-slate-700"
                    required>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                    Description
                </label>
                <textarea name="description" rows="3"
                    placeholder="Décrivez brièvement le service..." 
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all placeholder:text-slate-400 text-slate-700"
                    required>{{ old('description') }}</textarea>
            </div>

            <!-- Bouton Enregistrer -->
            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-500/30 transform active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Enregistrer le service
                </button>
            </div>
        </form>

        <!-- Lien de retour -->
        <div class="mt-8 pt-6 border-t border-slate-100 text-center">
            <a href="{{ url('/accueil') }}" class="text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors inline-flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à l'accueil
            </a>
        </div>
    </div>

</body>
</html>