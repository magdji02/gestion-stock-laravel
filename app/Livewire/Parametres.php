<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Setting;
use Livewire\WithFileUploads;

class Parametres extends Component
{
    use WithFileUploads;

    // Informations de l'entreprise
    public $nom_entreprise;
    public $adresse;
    public $ville;
    public $code_postal;
    public $pays;
    public $telephone;
    public $email;
    public $site_web;
    public $logo;
    public $devise;
    public $tva_defaut;
    public $siret;
    public $description;

    protected $rules = [
        'nom_entreprise' => 'required|string|max:255',
        'adresse' => 'nullable|string|max:500',
        'ville' => 'nullable|string|max:255',
        'code_postal' => 'nullable|string|max:20',
        'pays' => 'nullable|string|max:255',
        'telephone' => 'nullable|string|max:50',
        'email' => 'nullable|email|max:255',
        'site_web' => 'nullable|url|max:255',
        'devise' => 'nullable|string|max:10',
        'tva_defaut' => 'nullable|numeric|min:0|max:100',
        'siret' => 'nullable|string|max:50',
        'description' => 'nullable|string|max:1000',
        'logo' => 'nullable|image|max:2048',
    ];

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        $this->nom_entreprise = Setting::get('nom_entreprise', 'Mon Entreprise');
        $this->adresse = Setting::get('adresse', '');
        $this->ville = Setting::get('ville', '');
        $this->code_postal = Setting::get('code_postal', '');
        $this->pays = Setting::get('pays', 'Sénégal');
        $this->telephone = Setting::get('telephone', '');
        $this->email = Setting::get('email', '');
        $this->site_web = Setting::get('site_web', '');
        $this->devise = Setting::get('devise', 'FCFA');
        $this->tva_defaut = Setting::get('tva_defaut', 18);
        $this->siret = Setting::get('siret', '');
        $this->description = Setting::get('description', '');
    }

    public function save()
    {
        $this->validate();

        // Sauvegarder les paramètres
        Setting::set('nom_entreprise', $this->nom_entreprise, 'string', 'entreprise', 'Nom de l\'entreprise');
        Setting::set('adresse', $this->adresse, 'string', 'entreprise', 'Adresse de l\'entreprise');
        Setting::set('ville', $this->ville, 'string', 'entreprise', 'Ville');
        Setting::set('code_postal', $this->code_postal, 'string', 'entreprise', 'Code postal');
        Setting::set('pays', $this->pays, 'string', 'entreprise', 'Pays');
        Setting::set('telephone', $this->telephone, 'string', 'entreprise', 'Numéro de téléphone');
        Setting::set('email', $this->email, 'string', 'entreprise', 'Adresse email');
        Setting::set('site_web', $this->site_web, 'string', 'entreprise', 'Site web');
        Setting::set('devise', $this->devise, 'string', 'entreprise', 'Devise par défaut');
        Setting::set('tva_defaut', $this->tva_defaut, 'number', 'entreprise', 'Taux de TVA par défaut');
        Setting::set('siret', $this->siret, 'string', 'entreprise', 'Numéro SIRET/NIN');
        Setting::set('description', $this->description, 'text', 'entreprise', 'Description de l\'entreprise');

        // Gérer le logo si fourni
        if ($this->logo) {
            $logoPath = $this->logo->store('logos', 'public');
            Setting::set('logo', $logoPath, 'file', 'entreprise', 'Logo de l\'entreprise');
        }

        session()->flash('success', 'Paramètres de l\'entreprise sauvegardés avec succès !');
    }

    public function render()
    {
        return view('livewire.parametres')->layout('layouts.app');
    }
}
