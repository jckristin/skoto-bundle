import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect(){
        console.log('[FivManage] Toolbar connected');
    }

    memberForm(event){
        const url = event.currentTarget.href;
        const itemId = event.params.itemId; 

        // On envoie l'événement au parent avec les deux infos
        this.dispatch('open-form', {
            detail: { 
                url: url,
                itemId: itemId
            },
            bubbles: true 
        });

    }
}