<?php

namespace App\Livewire;

use App\Models\Commentaire;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CommentaireForm extends Component
{
    public $personnageId;
    public $body;

    public function save()
    {
        $this->validate([
            'body' => 'required|min:3|max:500'
        ]);
       $grosMots = [
    'abruti','abrutie','abrutis','andouille','andouillette','andouilleux',
    'âne','âne bâté','âne de service','assimilé crétin','avorton',
    'baba','babouin','badaud','balourd','baltringue','banane','barjo',
    'barré','barrique','bas-du-front','batard','bécasse','bécassine',
    'béotien','bête','bête à manger du foin','bête de somme','bêtise ambulante',
    'bigorneau','blairot','blanc-bec','blasé','blochead','blouson noir',
    'bougre','bougre d’imbécile','bougre d’âne','bougre de con','boulet','boulette',
    'bouquin de merde','bourrique','bourrin','bousin','branquignol','branquignole',
    'branleur','branleuse','brêle','brute','brutasse','bruti','brutillon',
    'cabot','cafard','calamité','canaillou','cancre','cancrelat','caneton idiot',
    'caniche décérébré','casse-bonbons','casse-couilles','casse-pieds','casse-urne',
    'casseur de tête','catastrophe ambulante','chacal','chafouin','chameau',
    'charlot','charogne','chieur','chieuse','chiffe-molle','chinetoc idiot (générique non protégé)',
    'chiure','chleu idiot','chochotte (non protégé)','clampin','clandé nul','clochard (non protégé)',
    'clown','clown triste','clown raté','clown de pacotille','clown pourri','clown pathétique',
    'coco idiot','coincé','coléoptère','colosse aux pieds d’argile','comique raté',
    'con','con fini','con notoire','con absolu','con patenté','con invétéré','con de compétition',
    'conasse','connard','connarde','conneur','conne','connerie ambulante','conglomérat de stupidité',
    'congénital','contrefait','cornichon','couard','couardise','couenne',
    'couille molle','couillon','couillonne','couillonnade','coureur de fond du néant',
    'crapule','crasseux','crétin','crétine','crétinisme pur','crétin fini','crétinoïde',
    'crottin','crotte','crotte humaine','cruche','cruchasse','cucul','cuistre',
    'débilité ambulante','débile','débile profond','débilos','déchet','déchet humain',
    'décomposition sociale','déconneur','déconneuse','défaillant','dégénéré','dégénérée',
    'dégingandé','déglingué','dégueulasse','dégueulis','délabré','demi-portion',
    'demeuré','demeurée','démon de pacotille','désaxé','dissident débile','diarrhée humaine',
    'donut humain','doryphore','druide du néant','ducon','duconnot','dudu','dumbo',
    'empaffé','empaffée','empoté','empotée','enclume','enflure','engagé de merde',
    'épave','épave humaine','épluchure','escargot','escroquerie vivante','espèce de rien',
    'face de rat','face de pet','face de cul','fainéant','fainéante','fakir du néant',
    'fantoche','faquin','fatigué du bulbe','fennec idiot','fiel','fils de pute','fiotte',
    'flan','flanby humain','flemmard','flibustier raté','flûte cassée','folle du logis',
    'fou','folle','foutriquet','fripouille','froussard','frustré','fumasse','fumier',
    'garce (non protégé)','gland','glandeur','glandeuse','glandu','globule vide',
    'gobelin','gogol','gogole','gogolito','goinfre','gourd','gourde','goutte de rien',
    'gratte-papier raté','greluchon','greluchonne','grognasse','gros nul','grosse nouille',
    'grosse merde','guenille','guignol','guignole','hérisson déplumé','hurluberlu',
    'idiot','idiote','idiot profond','imbécile','imbécile heureux','imbécile complet',
    'incompétent','incompétente','inculte','incapable','influenza sociale',
    'jecroisrien','jocrisse','jambon','jugeotte en carton','kéké','kékéchose',
    'larve','larbin','lavette','lépreux social','limace','limace humaine',
    'loser','loserette','loustic','loutre stupide','luron cassé','macchabée mental',
    'malade du cerveau','malappris','malotru','marmotte vide','marsupilami idiot',
    'matou débile','maquereau raté','microbe','minus','minus habens','minuscules pensées',
    'miséreux','mioche insolent','mollusque','mollasson','morbaque','morveux',
    'motivation zéro','mufle','mule','muscadet éventé','nase','naze','nazillon débile (non protégé)','nazi','negro',
    'néant cosmique','niais','niaiseux','nigaud','nigaude','nihiliste du bulbe',
    'noob','nouille','nouillasse','nul','nulle','nul à chier','nulissime',
    'obus percé','ocelot idiot','œuf vide','oreille perdue','ordure','ordure infâme',
    'pancake humain','pantin','pantin brisé','paresseux','paresseuse','parasite',
    'patate','patachon','pathétique','pègre en mousse','péquenot','péquenaud',
    'pétasse','pignouf','pignouferie','pimbêche','pimbêche en carton','pingouin fatigué',
    'pioupiou idiot','pirate raté','plaie ambulante','planche pourrie','plouc',
    'pochtronc','poissard','pomme blette','pompette du cerveau','porcasse',
    'pourriture','pourri','poule mouillée','poulpe vide','pouille','pouilleux',
    'primate','produit raté','pustule','putréfaction sociale',
    'quasimoche','quiche','quiche molle','rameur du néant','ramassis de conneries',
    'raté','raté total','ratatouille mentale','rature humaine','renégat débile',
    'résidu','résidu de civilisation','rien','rigolo en carton','ringard',
    'roquet','rosbif idiot (générique)','rototo humain','routier du néant',
    'sac à foutre','sagouin','sale con','sale type','saleté','salop','salope','saloperie','salopard',
    'sapajou','scélérat','scorie','serpillère','serpillère humaine','simplet','simplette',
    'sinistre abruti','singe savant raté','snob inculte','sociopathe de comptoir',
    'sot','sotte','sottise ambulante','souillon','sous-doué','sous-merde',
    'stupide','stupide chronique','suce-cailloux','super-crétin','surineur de pacotille',
    'tabouret vide','tache','tâcheron','tarlouin (non protégé)','tas de boue','tas de merde',
    'taupe aveugle','tête de con','tête de gland','tête de linotte','tête de mule',
    'têtu','timbré','timbrée','tocard','tocarde','toqué','toquée','torchon humain',
    'tortue idiote','totem du néant','triple buse','triple idiot','triso de service (non protégé)',
    'trou à rats','trouduc','trou du cul','truand raté','tuberculeux social (non protégé)',
    'type louche','vaurien','vaurienne','veinard du néant','vermine','vermine humaine',
    'vessie percée','vieux croûton','vieux débris','vide sidéral','vide-cerveau',
    'zigoto','zigomar','zozo','zéro','zéro absolu','zézette en mousse'
];


        // On parcourt la liste des mots interdits
        foreach ($grosMots as $mot) {
            // stripos cherche le mot sans se soucier des MAJUSCULES/minuscules
            if (stripos($this->body, $mot) !== false) {

                // Si on trouve un gros mot, on ajoute une erreur au champ 'body'
                $this->addError('body', "Gueux ! Le mot '$mot' est indigne de la Cour. Surveillez votre langage !");

                // ⛔ ET ON ARRÊTE TOUT ICI (on ne sauvegarde pas)
                return;
            }
        }

        Commentaire::create([
            'user_id' => Auth::id(),
            'personnage_id' => $this->personnageId,
            'body' => $this->body
        ]);

        $this->body = '';

        $this->dispatch('commentPosted');

        session()->flash('message', 'Message envoyé à la cour.');
    }

    public function render()
    {
        return view('livewire.commentaire-form');
    }
}
