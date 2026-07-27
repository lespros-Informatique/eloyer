const LINK = window.location.origin + '/eloyer/public/';
const LINKS = window.location.origin + '/'; // En local il faut ajouter tontine/ pour que çà passe!

function showAlert(title, message, icon = 'success') {
    Swal.fire({
        title: `<span style="font-size: 24px;">${title}</span>`,
        html: `<span style="font-size: 18px;">${message}</span>`,
        icon: icon,
        confirmButtonText: '<span style="font-size: 16px;">OK</span>'
    });
}
// $(document).ajaxStart(function() { Pace.restart(); });
function connexion() {
    $('.connexionForm').on('submit', function (e) {
        e.preventDefault(); // Empêche la soumission normale du formulaire
        $.ajax({
            url: LINK + 'adminController/connexion',
            type: 'POST',
            data: $(this).serialize(),
            beforeSend: function () {
                loading('.btnConnexion', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
            },
            success: function (response) {
                loading('.btnConnexion', false, '<button type="submit" class="btn btn-primary py-0 btn-block btnConnexion">Se connecter  <i class="fas fa-sign-in-alt"></i></button>'); // desactiver loader
                // Simule une connexion réussie (remplace cela par ta logique backend)
                
                if (response == 1) {
                    showAlert('Connexion réussie !', 'Bienvenue sur E-loyer.', 'success');
                    window.location.href = LINK;
                } else {
                showAlert('Désolé !', response, 'error');
                }
            },
            error: function (xhr, status, error) {
                alert('Erreur : ' + error);
            }
        });
    });
}

function togglePassword() {
    var passwordField = document.getElementById("password");
    var toggleIcon = document.getElementById("togglePasswordIcon");
    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordField.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
}
 // Fonction pour détecter le réseau et afficher le logo

function verifForm(fields)  // verification des champs du  formulaire
{
    fields.forEach(field => {
        const input = document.getElementById(field.id);
        input.addEventListener('input', function () {
            validateField(input, field.regex, field.errorMessage);
        });
    });

    function validateForm() // verifie un champ 
    {
        let isValid = true;
        fields.forEach(field => {
            const input = document.getElementById(field.id);
            if (!validateField(input, field.regex, field.errorMessage)) {
                isValid = false;
            }
        });

        return isValid;
    }

    function validateField(input, regex, errorMessage) {
        const errorElement = document.getElementById(input.id + 'Error');
        const iconElement = input.nextElementSibling.querySelector('i'); // Sélectionne l'icône
    
        if (!regex.test(input.value)) {
            input.classList.add('invalid');  // Ajoute la classe 'invalid' pour la bordure rouge
            input.classList.remove('valid'); // Retire la classe 'valid'
            errorElement.innerHTML = `<i class="fa fa-exclamation-circle mr-2"></i> ${errorMessage}`;
            errorElement.classList.add('text-red-500'); // Applique la couleur rouge à l'erreur
            iconElement.classList.add('text-red-500'); // Applique la couleur rouge à l'icône
            return false;
        } else {
            input.classList.add('valid');   // Ajoute la classe 'valid' pour la bordure verte
            input.classList.remove('invalid');  // Retire la classe 'invalid'
            errorElement.innerHTML = '';    // Efface le message d'erreur
            errorElement.classList.remove('text-red-500'); // Retire la couleur rouge de l'erreur
            iconElement.classList.remove('text-red-500'); // Retire la couleur rouge de l'icône
            iconElement.classList.add('text-green-500'); // Applique la couleur verte à l'icône
            return true;
        }
    }
    

    return validateForm;
}
function tableField(includeFields) {
    const allFields = {
        nom_pro: { id: 'nom_pro', regex: /.+/, errorMessage: 'Le nom est requis.' },
        nom_admin: { id: 'nom_admin', regex: /.+/, errorMessage: 'Le nom est requis.' },
        tel_pro: { 
            id: 'tel_pro', 
            regex: /^(07|05|01)\d{8}$/, 
            errorMessage: 'Veuillez entrer un numéro de téléphone valide qui commence par 07, 05, ou 01, suivi de 8 chiffres.' 
        },

         tel_admin: { 
            id: 'tel_admin', 
            regex: /^(07|05|01)\d{8}$/, 
            errorMessage: 'Veuillez entrer un numéro de téléphone valide qui commence par 07, 05, ou 01, suivi de 8 chiffres.' 
        },
        
        // Pièce d'identité (vérifie si un fichier a été sélectionné et accepte les types .jpg, .png, .pdf)
        piece_pro: { 
            id: 'piece_pro', 
            regex: /^[A-Z0-9]{8,15}$/, 
            errorMessage: 'Veuillez entrer un numéro de pièce valide (CNI ou Passeport : 8 à 15 caractères, lettres et chiffres).' 
        },
        
        // Mot de passe (vérifie que le mot de passe est égal à "PRO-01" ou qu'il est présent)
        password_pro: { id: 'password_pro', regex: /^(PRO-01)$/, errorMessage: 'Le mot de passe est incorrect.' },
        password_admin: { id: 'password_admin', regex: /^(ADMIN-01)$/, errorMessage: 'Le mot de passe est incorrect.' },
        an_password_pro: { id: 'an_password_pro', regex: /.+/, errorMessage: 'L\'ancien mot de passe est incorrect.' },
        n_password_pro: { id: 'n_password_pro', regex: /.+/, errorMessage: 'Le nouveau mot de passe est incorrect.' },
        
        // Photo recto (vérifie si un fichier a été sélectionné et accepte les types .jpg, .png)
        photo_recto_pro: { id: 'photo_recto_pro', regex: /.+/, errorMessage: 'Veuillez télécharger la photo recto (formats acceptés : .jpg, .png).' },
        role: { id: 'role', regex: /^(?!default$).+$/, errorMessage: 'Veuillez sélectionner un role valide.' },

        // Photo verso (vérifie si un fichier a été sélectionné et accepte les types .jpg, .png)
        photo_verso_pro: { id: 'photo_verso_pro', regex: /.+/, errorMessage: 'Veuillez télécharger la photo verso (formats acceptés : .jpg, .png).' },

        libelle_forfait: { id: "libelle_forfait", regex: /^[a-zA-Z0-9\s\-]{3,100}$/, errorMessage: "Veuillez entrer un libellé valide (3 à 100 caractères)."},
        prix_forfait: { id: "prix_forfait",regex: /^[1-9]\d{3,6}$/, errorMessage: "Veuillez entrer un prix valide (minimum 1000)."},
        avantage: { id: "avantage",regex: /^[1-9]\d{0,2}$/, errorMessage: "Veuillez entrer un avantage valide (entre 1 et 999)."},
        nom_locataire: { id: 'nom_locataire', regex: /.+/, errorMessage: 'Le nom est requis.' },
        tel_locataire: { 
            id: 'tel_locataire', 
            regex: /^(07|05|01)\d{8}$/, 
            errorMessage: 'Veuillez entrer un numéro de téléphone valide qui commence par 07, 05, ou 01, suivi de 8 chiffres.' 
        },
        profession_locataire: { id: 'profession_locataire', regex: /.+/, errorMessage: 'La profession est requis.' },

        password_locataire: { id: 'password_locataire', regex: /^(LOC-01)$/, errorMessage: 'Le mot de passe est incorrect.' },
        amount: { id: 'amount', regex: /^[1-9]\d*$/, errorMessage: 'Saisissez un nombre entier positif supérieur à 0.' },

    };

    return includeFields.map(field => allFields[field]);  // Retourne uniquement les champs spécifiés dans includeFields
}

function formIsValided(table)  // recreate Datatable
{
    const fields = tableField(table); // Exemple d'utilisation de la fonction tableField
    const formIsValidTable = verifForm(fields); // Fonction de validation des champs
    return formIsValidTable();
}

function loading(selector, status, message) {
    $(selector).html(message);
    $(selector).attr('disabled', status);
}

function addPro() // form proprietaire
{
    $('.formPro').on('submit', function (e) {
        e.preventDefault();

        const table = ['nom_pro', 'tel_pro', 'password_pro', 'piece_pro', 'photo_recto_pro', 'photo_verso_pro'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = new FormData(this);
            $.ajax({
                url: LINK + 'proController/add',
                type: 'POST',
                data: formData,
                processData: false,  // Ne pas traiter les données
                contentType: false,  // Ne pas définir de type de contenu (FormData l'a géré)
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Enregistrement effectué avec succès.', 'success');
                        // Clear the form
                        viderForm('.formPro');
                        location.reload(); // Actualise la page si nécessaire
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}
function addAdmin() // form admin
{
    $('.formAdmin').on('submit', function (e) {
        e.preventDefault();

        const table = ['nom_admin', 'tel_admin', 'password_admin',"role"];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            console.log(formData);
            
            $.ajax({
                url: LINK + 'adminController/add',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Enregistrement effectué avec succès.', 'success');
                        // Clear the form
                        viderForm('.formAdmin');
                        location.reload(); // Actualise la page si nécessaire
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}
function editAdmin() // form admin edit
{
    $('.formEditAdmin').on('submit', function (e) {
        e.preventDefault();
        const table = ['nom_admin', 'tel_admin','role'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            $.ajax({
                url: LINK + 'adminController/edit',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Modification effectué avec succès.', 'success');
                        // Clear the form
                        setInterval(()=>{
                            window.location.href = LINK + 'admin/list';

                        },2000)
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}

function editProfilAdmin() // form admin edit profil
{
    $('.formEditProfil').on('submit', function (e) {
        e.preventDefault();
        const table = ['nom_admin', 'tel_admin','piece_pro'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            $.ajax({
                url: LINK + 'adminController/editProfil',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Modification effectué avec succès.', 'success');
                        // Clear the form
                        setInterval(()=>{
                            location.reload();
                        },2000)
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}
function passwordAdmin() // form admin edit password
{
    $('.formEditPasswordAdmin').on('submit', function (e) {
        e.preventDefault();
        const table = ['an_password_pro', 'n_password_pro'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            $.ajax({
                url: LINK + 'adminController/editPassword',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Modification effectué avec succès.', 'success');
                        // Clear the form
                        setInterval(()=>{
                            location.reload();
                        },2000)
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}
function changeById(id) {
    event.preventDefault(); // Empêche le rechargement si le bouton est dans un <form>

    Swal.fire({
        title: `<span style="font-size: 24px;">Attention!</span>`,
        html: `<span style="font-size: 18px;">Voulez-vous vraiment changer ?</span>`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: '<span style="font-size: 16px;">Accepter</span>',
        cancelButtonText: '<span style="font-size: 16px;">Annuler</span>',
    }).then((result) => {
        if (result.isConfirmed) {
            
            $.ajax({
                method: "POST",
                url: LINK + "adminController/changer",
                data: { id_admin: id, btn_changer: 1 },  // Envoi de l'ID au serveur
                success: function (rep) {
                    let data = rep.split('#');
                    if (data[0] == 1) {
                        showAlert('Félicitations !', 'Enregistrement effectué avec succès.', 'success');
                        setInterval(()=>{
                        location.reload(); // Actualise la page si nécessaire

                        },2000)                        
                    }
                },
                error: function (xhr, status, error) {
                    showAlert('Désolé !', response, 'error');
                }
            });
        }
    });
}
function animateCounters() {
    const counters = document.querySelectorAll(".stat-box");

    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute("data-target").replace(/\s/g, ''), 10); // Supprime les espaces pour les nombres formatés
        let current = 0;
        const increment = target / 100; // Ajuste la vitesse

        function updateCounter() {
            current += increment;
            if (current < target) {
                counter.textContent = Math.ceil(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target.toLocaleString('fr-FR'); // Format français (ex: 1 000)
            }
        }

        updateCounter();
    });
}
function addForfait() // form forfait
{
    $('.formForfait').on('submit', function (e) {
        e.preventDefault();

        const table = ['libelle_forfait', 'prix_forfait', 'avantage'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            
            $.ajax({
                url: LINK + 'forfaitController/add',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Enregistrement effectué avec succès.', 'success');
                        // Clear the form
                        location.reload(); // Actualise la page si nécessaire
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}
  
function editForfait() // form forfait edit
{
    $('.formEditForfait').on('submit', function (e) {
        e.preventDefault();
        const table = ['libelle_forfait', 'prix_forfait', 'avantage'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            $.ajax({
                url: LINK + 'forfaitController/edit',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Modification effectué avec succès.', 'success');
                        // Clear the form
                        setInterval(()=>{
                            window.location.href = LINK + 'forfait/list';

                        },2000)
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}

function addEditPhoto() // form edit photo
{
    $('.formEditPhoto').on('submit', function (e) {
        e.preventDefault();

        // const table = [ 'photo_recto_pro', 'photo_verso_pro'];

        // Vérifie si le formulaire est valide
        // if (formIsValided(table)) 
        // {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = new FormData(this);
            $.ajax({
                url: LINK + 'proController/editPhoto',
                type: 'POST',
                data: formData,
                processData: false,  // Ne pas traiter les données
                contentType: false,  // Ne pas définir de type de contenu (FormData l'a géré)
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Enregistrement effectué avec succès.', 'success');
                        // Clear the form
                        location.reload(); // Actualise la page si nécessaire
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        // }
    });
}
function addLocataire() // form locataire
{
    $('.formLocataire').on('submit', function (e) {
        e.preventDefault();

        const table = ['nom_locataire', 'tel_locataire', 'password_locataire', 'profession_locataire'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            $.ajax({
                url: LINK + 'locataireController/add',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Enregistrement effectué avec succès.', 'success');
                        // Clear the form
                        location.reload(); // Actualise la page si nécessaire
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}
function editlocataire() // form locataire edit
{
    $('.formEditLocataire').on('submit', function (e) {
        e.preventDefault();
        const table = ['nom_locataire', 'tel_locataire','profession_locataire'];

        // Vérifie si le formulaire est valide
        if (formIsValided(table)) 
        {
            // Créer un objet FormData pour gérer l'upload de fichiers
            let formData = $(this).serialize();
            $.ajax({
                url: LINK + 'locataireController/edit',
                type: 'POST',
                data: formData,
                beforeSend: function () {
                    loading('.btn_actions', 'disabled', '<i class="fa fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                },
                success: function (response) {
                    // console.log(response);return;
                    
                    loading('.btn_actions', false, '<button type="submit" class="btn btn-primary btn_action">Sauvegarder</button>'); // desactiver loader
                    if (response == 1) {
                        showAlert('Félicitations !', 'Modification effectué avec succès.', 'success');
                        // Clear the form
                        setInterval(()=>{
                            window.location.href = LINK + 'locataire/list';

                        },2000)
                    } else {
                        showAlert('Désolé !', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Erreur :' + error);
                }
            });
        }
    });
}

function formPaiement() // formpaiement (mount entrer)
{
    $(".formPaiement").on('submit', function (e) {
        e.preventDefault();
        const table = ['amount'];
        if (formIsValided(table))  // Vérifie si le formulaire est valide
        {
            var data = $(this).serialize();
            Swal.fire({
                title: `<span style="font-size: 24px;">Attention!</span>`,
                html: `<span style="font-size: 18px;">Voulez-vous continuer le paiement ?</span>`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: '<span style="font-size: 16px;">Oui</span>',
                cancelButtonText: '<span style="font-size: 16px;">Non</span>',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        method: "POST",
                        url: LINK + "paiementControl/add",
                        data: data,
                        beforeSend: function () {
                            loading('.btn_disabled', 'disabled', '<i class="fas fa-spinner fa-spin fa-2x text-light"></i>'); // activer loader
                        },
                        success: function (rep) {
                            let response = JSON.parse(rep);
                            // Réactiver le bouton ou masquer le loader après la requête
                            loading('.btn_disabled', false, '<button type="submit" class="btn btn-success"><i class="fa fa-check-circle"></i> Confirmer le paiement</button>');
                            if (response.status === 1) {
                              window.open(response.msg);
                            } else {// si il ya eu une erreur 
                            showAlert('Désolé !', response.msg, 'error');
                            }

                        },
                    });
                } else {
                    $('.form-loader').hide();
                }
            });
        }
    });
}

function redirection (url){
    window.location.href = url;
}