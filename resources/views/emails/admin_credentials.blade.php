@component('mail::message')
# Bienvenue Administrateur {{ $name }},

Votre compte pour la gestion de la clinique a été créé avec succès. 
Voici vos identifiants temporaires :

**Email :** {{ $email ?? 'Votre adresse email' }}  
**Mot de passe temporaire :** `{{ $password }}`

@component('mail::button', ['url' => route('login')])
Se connecter
@endcomponent

**Note importante :** Pour des raisons de sécurité, veuillez changer votre mot de passe dès votre première connexion.

Cordialement,  
L'équipe technique de la Clinique.
@endcomponent