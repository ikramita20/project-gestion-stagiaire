<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Stagiaire;
use App\Models\Absence;
use App\Models\Payment;

class StagiaireController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Stagiaire::query();

            if ($request->has('cin')) {
                $query->where('cin', 'like', '%'.$request->cin.'%');
            }

            $stagiaires = $query->latest()->get();
            
            return view('dashboard', compact('stagiaires'));
        } catch (\Exception $e) {
            return view('dashboard', ['stagiaires' => []])
                ->with('error', "Erreur de chargement : ".$e->getMessage());
        }
    }

    public function create()
    {
        return view('stagiaire.ajouter');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'cin' => 'required|string|max:10|unique:stagiaires',
            'date_inscription' => 'required|date',
            'date_naissance' => 'required|date',
            'num_tel' => 'required|string|max:15',
            'filiere' => 'required|string',
            'date_depart' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'annee' => 'nullable|integer',
            'note_deplome' => 'nullable|numeric|between:0,20',
            'statut' => 'nullable|in:admis,non admis',
        ]);

        $data = array_map(function ($value) {
            return $value === '' ? null : $value;
        }, $validatedData);

        Stagiaire::create($data);

        return redirect()->route('dashboard')->with([
            'success' => 'Stagiaire ajouté avec succès !',
            'alert-class' => 'alert-success'
        ]);
    }

    public function search(Request $request)
    {
        $cin = $request->input('cin');
        $stagiaires = Stagiaire::where('cin', 'like', "%$cin%")->get();

        $html = '';

        if ($stagiaires->isEmpty()) {
            $html = '<tr><td colspan="3">Aucun stagiaire trouvé.</td></tr>';
        } else {
            foreach ($stagiaires as $stagiaire) {
                $html .= '
                    <tr>
                        <td>' . $stagiaire->cin . '</td>
                        <td>' . $stagiaire->nom . ' ' . $stagiaire->prenom . '</td>
                        <td>
                            <a href="' . route('stagiaire.show', $stagiaire->id) . '" class="btn btn-info">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                        </td>
                    </tr>';
            }
        }

        return response()->json($html);
    }

    public function show($id)
    {
        try {
            $stagiaire = Stagiaire::with(['absences', 'payments'])
                ->findOrFail($id);        
            
            return view('stagiaire.show', compact('stagiaire'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with([
                'error' => 'Erreur lors du chargement du stagiaire: '.$e->getMessage(),
                'alert-class' => 'alert-danger'
            ]);
        }
    }

    public function edit($id)
    {
        $stagiaire = Stagiaire::findOrFail($id);
        return view('stagiaire.edit', compact('stagiaire'));
    }

    public function update(Request $request, $id)
    {
        $stagiaire = Stagiaire::findOrFail($id);

        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'cin' => 'required|string|max:10|unique:stagiaires,cin,'.$id,
            'date_inscription' => 'required|date',
            'date_naissance' => 'required|date',
            'num_tel' => 'required|string|max:15',
            'filiere' => 'required|string',
            'date_depart' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'annee' => 'nullable|integer',
            'note_deplome' => 'nullable|numeric|between:0,20',
            'statut' => 'nullable|in:admis,non admis',
        ]);
        
        $data = array_map(function ($value) {
            return $value === '' ? null : $value;
        }, $validatedData);

        $stagiaire->update($data);

        return redirect()->route('stagiaire.show', $stagiaire->id)->with([
            'success' => 'Stagiaire mis à jour avec succès !',
            'alert-class' => 'alert-warning'
        ]);
    }


    public function destroy($id)
{
    DB::beginTransaction();
    
    try {
        $stagiaire = Stagiaire::findOrFail($id);
        $stagiaire->payments()->delete();
        $stagiaire->absences()->delete();
        $stagiaire->delete();
        
        DB::commit();
        
        return redirect()->route('dashboard')->with([
            'success' => 'Stagiaire supprimé avec succès !',
            'alert-class' => 'alert-danger' 
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with([
            'error' => 'Erreur lors de la suppression : '.$e->getMessage(),
            'alert-class' => 'alert-danger'
        ]);
    }
}

    public function storeAbsence(Request $request, $stagiaireId)
{
    $request->validate([
        'date' => 'required|date',
        'justified' => 'nullable|boolean',
        'reason' => 'nullable|string',
    ]);

    $stagiaire = Stagiaire::findOrFail($stagiaireId);
    

    $stagiaire->absences()->create([
        'date' => $request->input('date'),
        'justified' => $request->input('justified', false),
        'reason' => $request->input('reason'),
    ]);

    return redirect()->route('stagiaire.show', $stagiaire->id)
                     ->with('success', 'Absence ajoutée avec succès');
}

public function storePayment(Request $request, $stagiaireId)
{
    $request->validate([
        'date' => 'required|date',
        'amount' => 'required|numeric',
        'method' => 'required|string',
    ]);

    $stagiaire = Stagiaire::findOrFail($stagiaireId);

    $stagiaire->payments()->create([
        'date' => $request->input('date'),
        'amount' => $request->input('amount'),
        'method' => $request->input('method'),
    ]);

    return redirect()->route('stagiaire.show', $stagiaire->id)
                     ->with('success', 'Paiement ajouté avec succès');
}
public function deleteAbsence($id)
{
    try {
        $absence = Absence::findOrFail($id);
        $stagiaireId = $absence->stagiaire_id;
        $absence->delete();

        return redirect()->route('stagiaire.show', $stagiaireId)
                         ->with('success', 'Absence supprimée avec succès');
    } catch (\Exception $e) {
        return back()->with('error', "Erreur lors de la suppression de l'absence: ".$e->getMessage());
    }
}

public function deletePayment($id)
{
    try {
        $payment = Payment::findOrFail($id);
        $stagiaireId = $payment->stagiaire_id;
        $payment->delete();

        return redirect()->route('stagiaire.show', $stagiaireId)
                         ->with('success', 'Paiement supprimé avec succès');
    } catch (\Exception $e) {
        return back()->with('error', "Erreur lors de la suppression du paiement: ".$e->getMessage());
    }
}
}