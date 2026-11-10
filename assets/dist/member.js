import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    // ✅ 1. On déclare la Target qui va contenir la liste des formulaires
    static targets = ['formsList'];
    // ✅ On déclare le modal comme un "Outlet" (une dépendance Stimulus)
    static outlets = ['intelloctet--fiv-manage-bundle--fivManage-modal'];

    connect() {
        console.log('[FivManage] Member Controller connected');
    }

    disconnect() {
        console.log('[FivManage] Member Controller disconnected');
    }

    // Appelé par la Toolbar
    async openForm(event) {
        const url = event.detail.url;
        const itemId = event.detail.itemId;
        
        console.log("Ouverture du formulaire pour :", itemId);
        
        await this.addForm(url);
    }

    // ✅ 2. Méthode pour faire le fetch et injecter le HTML
    async addForm(url, scroll = true) {
        // Sécurité : on vérifie que la Target existe dans le HTML
        if (!this.hasFormsListTarget) {
            console.error("Erreur : Impossible de trouver la Target 'formsList' dans le HTML.");
            return;
        }

        // On affiche un petit message de chargement
        const loader = document.createElement('div');
        loader.className = 'p-4 text-gray-500 text-center animate-pulse';
        loader.textContent = 'Chargement du formulaire...';
        this.formsListTarget.appendChild(loader);

        try {
            // On appelle la route Symfony (ex: /product/add)
            const response = await fetch(url, { 
                headers: { 'X-Requested-With': 'XMLHttpRequest' } 
            });

            if (!response.ok) throw new Error('Erreur lors de la requête');

            const html = await response.text();
            loader.remove(); // On enlève le message de chargement

            // On crée un conteneur temporaire pour transformer le texte HTML en élément DOM
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            const newFormElement = tempDiv.firstElementChild;

            // On ajoute le formulaire dans la page
            this.formsListTarget.appendChild(newFormElement);
            
            // On scrolle vers le nouveau formulaire
            if (scroll) {
                newFormElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

        } catch (error) {
            loader.textContent = 'Erreur lors du chargement du formulaire.';
            console.error(error);
        }
    }

    // 1. Simple clic : Afficher les détails
    async showDetails(event) {
        const productId = event.detail.id;
        
        // On ouvre le modal et on met un message de chargement
        this.openModalWithLoading('Détails du produit', 'Chargement...');

        try {
            const response = await fetch(`/product/${productId}/details`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const html = await response.text();
            
            // ✅ On envoie le HTML au modal
            this.intelloctetSellerBundleSellerModalOutlet.setContent(html);
        } catch (error) {
            this.intelloctetSellerBundleSellerModalOutlet.setContent('<p class="text-red-500">Erreur de chargement.</p>');
        }
    }

    // 2. Double clic : Éditer le produit
    async editProduct(event) {
        const productId = event.detail.id;
        this.openModalWithLoading('Modifier le produit', 'Chargement du formulaire...');

        try {
            const response = await fetch(`/product/${productId}/edit`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const html = await response.text();
            
            this.intelloctetSellerBundleSellerModalOutlet.setContent(html);
        } catch (error) {
            this.intelloctetSellerBundleSellerModalOutlet.setContent('<p class="text-red-500">Erreur.</p>');
        }
    }

    // Méthode utilitaire pour ne pas répéter le code d'ouverture
    openModalWithLoading(title, message) {
        if (this.hasIntelloctetSellerBundleSellerModalOutlet) {
            this.intelloctetSellerBundleSellerModalOutlet.setTitle(title);
            this.intelloctetSellerBundleSellerModalOutlet.setContent(`<div class="text-center py-8 text-gray-500">${message}</div>`);
            this.intelloctetSellerBundleSellerModalOutlet.open();
        } else {
            console.error("Le modal est introuvable.");
        }
    }
}