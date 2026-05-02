<?php

namespace App\Http\Controllers\Api;
use Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Session;
use File;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PpeImport;

class KyourcController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function input_lbc (Request $request)
    {
        $codeapi = $request->codeapi;
        $typeop="";
        switch ($codeapi) {
            case 'A':
                $typeop="Anticipation";
                break;

            case 'E':
                $typeop="Epargne";
                break;
            

            case 'R':
                $typeop="Remboursement";
                break;

                
        }

    
        $pstatut = $request->pstatut;
        $pnumcompte = $request->pnumcompte;
        $pmontant = $request->pmontant;
        $pmodepaie = $request->pmodepaie;
        $psens = $request->psens;
        $pcodeagence = $request->pcodeagence;
        $pclient = $request->pclient;
        $pnom=$request->pnom;
        $pprenom=$request->pprenom;
        $pagrement = $request->pagrement;

    //Define your validation rules here.
    // psens  = depot ou retrait
    $rule_codapi = [
        'codeapi' => 'regex:/^[R,E,A]/|required'
    ];

    $rule_pstatut = [
        'pstatut' => 'required|numeric|max:2',
    ];

    $rules = [

        'pnumcompte' => 'required',
        'pmontant' => 'required|numeric',
        'pmodepaie' => 'required|numeric|max:3',
        'psens' => 'required|numeric|max:2',
        'pcodeagence' => 'required',
        'pclient' => 'required',
        'pagrement' => 'required',
        
        
    ];
    //Create a validator, unlike $this->validate(), this does not automatically redirect on failure, leaving the final control to you :)
    $validated_codapi = Validator::make($request->all(), $rule_codapi);

    $validated_pstatut = Validator::make($request->all(), $rule_pstatut);

    $validated = Validator::make($request->all(), $rules);
    
    

    //Check if the validation failed, return your custom formatted code here.

    if ($validated_codapi->fails()) {
         return response()->json(['status' => 'error', 'messages' => 'Code Api invalide.', 'errors' => $validated_codapi->errors()]);
    }else{

       
            if($validated_pstatut->fails())
            {
                return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated_pstatut->errors()]);
            }else{

                if ($pstatut == 1) {
                    if ($validated->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
                    }else{
                    
                    $data=array();
                        $data['pagrement']=$pagrement;
                        $data['pclient']=$pclient;
                        $data['pnumcompte']=$pnumcompte;
                        if ($pprenom) {
                            $data['prenom']=$prenom;
                        }
                         if ($pnom) {
                            $data['nom']=$prenom;
                        }
        
                        $data['typeop']=$typeop;
                        $data['pstatutop']=$pstatut;
                        $data['pmodpaie']=$pmodepaie;
                        $data['psens']=$psens;
                        $data['pcodeagence']=$pcodeagence;
                        $data['pagrement']=$pagrement;
                        if ($psens == 1) {
                        $data['pmontantopC']=$pmontant;
                        }else{
                        $data['pmontantopD']=$pmontant;
                        }


                    $id_operation=DB::table('tbl_operation')->insertGetID($data);


                    $dataA=array();
                    switch ($codeapi) {

                        case 'E':
                        $dataA['libellealert']="Opération suspecte EPARGNE";
                        break;

                        case 'A':
                        $dataA['libellealert']="Opération suspecte ANTICIPATION";
                        break;

                        case 'R':
                        $dataA['libellealert']="Opération suspecte REMBOURSEMENT";
                        break;
                    }
                        $dataA['id_operation']=$id_operation;
                        $dataA['pclient']=$pclient;
                        $dataA['codealert']=$typeop;
                        $dataA['typeop']=$typeop;
                        $dataA['montant']=$pmontant;
                        $dataA['codeagence']=$pcodeagence;
                        $dataA['pagrement']=$pagrement;
                        
                    DB::table('tbl_alert')->insert($dataA);
                    

                    

                    

                    return response()->json([
                        "palerte"=>1,
                    ]);


                    }
                }else{

                    if ($validated->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
                    }else{

                     $data=array();
                        $data['pagrement']=$pagrement;
                        $data['pnumcompte']=$pnumcompte;
                        $data['pclient']=$pclient;
                        if ($pprenom) {
                            $data['prenom']=$prenom;
                        }
                         if ($pnom) {
                            $data['nom']=$prenom;
                        }
                        $data['typeop']=$typeop;
                        $data['pstatutop']=$pstatut;
                        $data['pmodpaie']=$pmodepaie;
                        $data['psens']=$psens;
                        $data['pcodeagence']=$pcodeagence;
                        $data['pagrement']=$pagrement;
                        if ($psens == 1) {
                        $data['pmontantopC']=$pmontant;
                        }else{
                        $data['pmontantopD']=$pmontant;
                        }
                    $id_operation=DB::table('tbl_operation')->insertGetID($data);

                    switch ($codeapi) {

                        case 'E':
                        $dataA['libellealert']="EPARGNE enregistrée";
                        break;

                        case 'A':
                        $dataA['libellealert']="ANTICIPATION enregistrée";
                        break;

                        case 'R':
                        $dataA['libellealert']="REMBOURSEMENT enregistré";
                        break;
                    }
                        $dataA['id_operation']=$id_operation;
                        $dataA['pclient']=$pclient;
                        $dataA['codealert']=$typeop;
                        $dataA['typeop']=$typeop;
                        $dataA['montant']=$pmontant;
                        $dataA['codeagence']=$pcodeagence;
                        $dataA['pagrement']=$pagrement;
                        
                    DB::table('tbl_alert')->insert($dataA);
                    return response()->json([
                        "palerte"=>0,
                    ]);


                    }
                }
                    
            }

           

        }
        


    }



    public function client_lbck(Request $request)
    {
        $pcoderequete = $request->pcoderequete;
        $pclient = $request->pclient;
        $ptypec = $request->ptypec;
        $pprofil = $request->pprofil;
        $pnom = $request->pnom;
        $pprenom = $request->pprenom;
        $pestimation = $request->pestimation;
        $pestimationunite = $request->pestimationunite;
        $pdossierajour = $request->pdossierajour;
        $psinonpq = $request->psinonpq;
        $prevenusupaunmontant = $request->prevenusupaunmontant;
        $psourcemultiple = $request->psourcemultiple;
        $pactiviterisque2 = $request->pactiviterisque2;
        $pautreraison = $request->pautreraison;
        $pautreraisonlaquelle = $request->pautreraisonlaquelle;
        $pcommentaires = $request->pcommentaires;
        $pppe = $request->pppe;
        $pcodeagence=$request->pcodeagence;
        $prisque = $request->prisque;
        $pagrement = $request->pagrement;


        $client_ppe=DB::table('tbl_ppe')
            ->where('nom_ppe',$pnom)
            ->where('prenom_ppe',$pprenom)
            ->first();

        if ($client_ppe) {
            
            $pprofil = 3 ;
            $pppe = 1 ;
        }



        switch ($ptypec) {
            case 'P':
                $rules = [
                'pclient' => 'required|unique:tbl_client',
                'pnom' => 'required',
                'pprenom' => 'required',
                'pprofil' => 'required|numeric|regex:/^[1,2,3]/|',
                'pestimation' => 'required|numeric',
                'pestimationunite' => 'required|numeric|regex:/^[1,12]/|',
                'pdossierajour' => 'required|numeric|regex:/^[1,2]/|',
                'psinonpq' => 'required',
                'prevenusupaunmontant' => 'required|numeric|regex:/^[1,2]/|',
                'psourcemultiple' => 'required|numeric|regex:/^[1,2]/|',
                'pactiviterisque2' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraison' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraisonlaquelle' => 'required',
                'pcommentaires' => 'required',
                'pppe' => 'required|numeric|max:1',
                'prisque' => 'required|numeric|regex:/^[1,2]/|',
                'pcodeagence' => 'required',
                'pagrement' => 'required',
                ];

                $messages_rule = [
                'pclient.required' => 'pclient requis',
                'pnom.required' => 'pnom requis',
                'pprenom.required' => 'pprenom requis',
                'pprofil.required' => 'pprofil requis',
                'pestimation.required' => 'pestimation requis',
                'pestimationunite.required' => 'pestimationunite requis',
                'pdossierajour.required' => 'pdossierajour requis',
                'psinonpq.required' => 'psinonpq requis',
                'prevenusupaunmontant.required' => 'Les revenus annuels excèdent-ils FCFA 75.000.000 ?',
                'psourcemultiple.required' => 'Est-ce une personne dont les sources de revenus sont multiples et diverses ?',
                'pactiviterisque2.required' => 'Est-ce une personne exerçant une activité classé en risque 2 ?',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraisonlaquelle.required' => 'pautreraisonlaquelle requis',
                'pcommentaires.required' => 'pcommentaires requis',
                'pppe.required' => ' requis',
                'prisque.required' => 'prisque requis',
                'pcodeagence.required' => 'pcodeagence requis',
                'pagrement.required' => 'pagrement requis',
                ];
                break;

            default :
                $rules = [
                'pclient' => 'required|unique:tbl_client',
                'pnom' => 'required',
                'pprenom' => 'required',
                'pprofil' => 'required|numeric|regex:/^[1,2,3]/|',
                'pestimation' => 'required|numeric',
                'pestimationunite' => 'required|numeric|regex:/^[1,12]/|',
                'pdossierajour' => 'required|numeric|regex:/^[1,2]/|',
                'psinonpq' => 'required',
                'prevenusupaunmontant' => 'required|numeric|regex:/^[1,2]/|',
                'psourcemultiple' => 'required|numeric|regex:/^[1,2]/|',
                'pactiviterisque2' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraison' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraisonlaquelle' => 'required|',
                'pcommentaires' => 'required',
                'pppe' => 'required|numeric|max:1',
                'prisque' => 'required|numeric|regex:/^[1,2]/|',
                'pcodeagence' => 'required',
                'pagrement' => 'required',
                ];

                $messages_rule = [
                'pclient.required' => 'pclient requis',
                'pnom.required' => 'pnom requis',
                'pprenom.required' => 'pprenom requis',
                'pprofil' => 'pprofil requis',
                'pestimation.required' => 'pestimation requis',
                'pestimationunite.required' => 'pestimationunite requis',
                'pdossierajour.required' => 'pdossierajour requis',
                'psinonpq.required' => 'psinonpq requis',
                'prevenusupaunmontant.required' => 'Les revenus annuels excèdent-ils FCFA 500.000.000 ?',
                'psourcemultiple.required' => 'Est-ce une societe dont les sources de revenus sont multiples et diverses ?',
                'pactiviterisque2.required' => 'Est-ce une societe exerçant une activité classé en risque 2 ?',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraisonlaquelle.required' => 'pautreraisonlaquelle requis',
                'pcommentaires.required' => 'pcommentaires requis',
                'pppe.required' => 'pppe requis',
                'prisque.required' => 'prisque requis',
                'pcodeagence.required' => 'pcodeagence requis',
                'pagrement.required' => 'pagrement requis',
                ];
                break;

                
        }

        if ($pautreraison == 2 || $prevenusupaunmontant == 2 || $pactiviterisque2 == 2 || $psourcemultiple == 2 || $pppe == 2) {
            $SAI_Risque = 2;
        $data['risque']=$SAI_Risque;

        }else{
            $SAI_Risque = 1;
        $data['risque']=$SAI_Risque;

        }

        $validated = Validator::make($request->all(), $rules, $messages_rule);
        
        $rule_pcoderequete = [
        'pcoderequete' => 'regex:/^[A,U]/|required'
        ];

        $validated_pcoderequete = Validator::make($request->all(), $rule_pcoderequete, $messages = [
        'pcoderequete.required' => 'Le code de la requete est requis',
        ]);


       


        if ($validated_pcoderequete->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated_pcoderequete->errors()]);
        }else{

        
        $rule_typec = [
        'ptypec' => 'regex:/^[P,MG,MS]/|required'
        ];

        $validated_typec = Validator::make($request->all(), $rule_typec, $messages = [
        'ptypec.required' => 'Le type client est requis',
        ]);


        switch ($pcoderequete) {
            case 'A':
             
            if($validated_typec->fails())
            {
                return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated_typec->errors()]);
            }else{


                
                if ($validated->fails()) {
                            return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
                }else{ 

                    $data=array();
                    $data['pclient']=$pclient;
                    $data['typclient']=$ptypec;
                    $data['nom']=$pnom;
                    $data['prenom']=$pprenom;
                    $data['niveauprofil']=$pprofil;
                    $data['estimation']=$pestimation;
                    $data['estimationunite']=$pestimationunite;
                    $data['dossierajour']=$pdossierajour;
                    $data['sinonpq']=$psinonpq;
                    $data['revenusupaumontant']=$prevenusupaunmontant;
                    $data['sourcemultiple']=$psourcemultiple;
                    $data['activiterisque2']=$pactiviterisque2;
                    $data['autreraison']=$pautreraison;
                    $data['autreraisonlaquelle']=$pautreraisonlaquelle;
                    $data['commentaires']=$pcommentaires;
                    $data['ppe']=$pppe;
                    $data['risque']=$SAI_Risque;
                    $data['pcodeagence']=$pcodeagence;
                    $data['pagrement']=$pagrement;
                   
                            
                    DB::table('tbl_client')->insert($data);

                    return response()->json([
                        "message"=>"Ajout du client reussie",
                        "SAI_Risque"=>$SAI_Risque,
                        "ppe"=>$pppe,
                        "pprofil"=>$pprofil,
                    ],200);

                }
         
            }

            break;


            case 'U':
             
            if($validated_typec->fails())
            {
                return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated_typec->errors()]);
            }else{


                
                

                    $data=array();
                    $data['pclient']=$pclient;
                    $data['typclient']=$ptypec;
                    $data['nom']=$pnom;
                    $data['prenom']=$pprenom;
                    $data['niveauprofil']=$pprofil;
                    $data['estimation']=$pestimation;
                    $data['estimationunite']=$pestimationunite;
                    $data['dossierajour']=$pdossierajour;
                    $data['sinonpq']=$psinonpq;
                    $data['revenusupaumontant']=$prevenusupaunmontant;
                    $data['sourcemultiple']=$psourcemultiple;
                    $data['activiterisque2']=$pactiviterisque2;
                    $data['autreraison']=$pautreraison;
                    $data['autreraisonlaquelle']=$pautreraisonlaquelle;
                    $data['commentaires']=$pcommentaires;
                    $data['ppe']=$pppe;
                    $data['risque']=$SAI_Risque;
                    $data['pcodeagence']=$pcodeagence;
                    $data['pagrement']=$pagrement;
                    
                            
                    DB::table('tbl_client')
                        ->where('pclient',$pclient)
                        ->update($data);

                    return response()->json([
                        "message"=>"Succes de la mis a jour",
                        "SAI_Risque"=>$SAI_Risque,
                        "ppe"=>$pppe,
                        "pprofil"=>$pprofil,
                    ],200);

               
         
            }

            break;

        }
    }

}




public function client_lbc(Request $request)
    {
        $pcoderequete = $request->pcoderequete;
        $pclient = $request->pclient;
        $pprofil = $request->pprofil;
        $ptypec = $request->ptypec;
        $pnom = $request->pnom;
        $pprenom = $request->pprenom;
        $pestimation = $request->pestimation;
        $pestimationunite = $request->pestimationunite;
        $pdossierajour = $request->pdossierajour;
        $psinonpq = $request->psinonpq;
        $prevenusupaunmontant = $request->prevenusupaunmontant;
        $psourcemultiple = $request->psourcemultiple;
        $pactiviterisque2 = $request->pactiviterisque2;
        $pautreraison = $request->pautreraison;
        $pautreraisonlaquelle = $request->pautreraisonlaquelle;
        $pcommentaires = $request->pcommentaires;
        $prisque = $request->prisque;
        $pppe = $request->pppe;
        $pcodeagence=$request->pcodeagence;
        $pagrement = $request->pagrement;

        $client_ppe=DB::table('tbl_ppe')
            ->where('nom_ppe',$pnom)
            ->where('prenom_ppe',$pprenom)
            ->first();

        if ($client_ppe) {
            
            $pprofil = 3 ;
            $pppe = 1 ;
        }




        switch ($ptypec) {
            case 'P':
                $rules = [
                'pclient' => 'required|unique:tbl_client',
                'pnom' => 'required',
                'pprenom' => 'required',
                'pprofil' => 'required|numeric|regex:/^[1,2,3]/|',
                'pestimation' => 'required|numeric',
                'pestimationunite' => 'required|numeric|regex:/^[1,12]/|',
                'pdossierajour' => 'required|numeric|regex:/^[1,2]/|',
                'psinonpq' => 'required',
                'prevenusupaunmontant' => 'required|numeric|regex:/^[1,2]/|',
                'psourcemultiple' => 'required|numeric|regex:/^[1,2]/|',
                'pactiviterisque2' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraison' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraisonlaquelle' => 'required',
                'pcommentaires' => 'required',
                'pppe' => 'required|numeric|max:1',
                'prisque' => 'required|numeric|regex:/^[1,2]/|',
                'pcodeagence' => 'required',
                'pagrement' => 'required',
                ];

                $messages_rule = [
                'pclient.required' => 'pclient requis',
                'pnom.required' => 'pnom requis',
                'pprenom.required' => 'pprenom requis',
                'pprofil.required' => 'pprofil requis',
                'pestimation.required' => 'pestimation requis',
                'pestimationunite.required' => 'pestimationunite requis',
                'pdossierajour.required' => 'pdossierajour requis',
                'psinonpq.required' => 'psinonpq requis',
                'prevenusupaunmontant.required' => 'Les revenus annuels excèdent-ils FCFA 75.000.000 ?',
                'psourcemultiple.required' => 'Est-ce une personne dont les sources de revenus sont multiples et diverses ?',
                'pactiviterisque2.required' => 'Est-ce une personne exerçant une activité classé en risque 2 ?',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraisonlaquelle.required' => 'pautreraisonlaquelle requis',
                'pcommentaires.required' => 'pcommentaires requis',
                'pppe.required' => ' requis',
                'prisque.required' => 'prisque requis',
                'pcodeagence.required' => 'pcodeagence requis',
                'pagrement.required' => 'pagrement requis',
                ];
                break;

            default :
                $rules = [
                'pclient' => 'required|unique:tbl_client',
                'pnom' => 'required',
                'pprenom' => 'required',
                'pprofil' => 'required|numeric|regex:/^[1,2,3]/|',
                'pestimation' => 'required|numeric',
                'pestimationunite' => 'required|numeric|regex:/^[1,12]/|',
                'pdossierajour' => 'required|numeric|regex:/^[1,2]/|',
                'psinonpq' => 'required',
                'prevenusupaunmontant' => 'required|numeric|regex:/^[1,2]/|',
                'psourcemultiple' => 'required|numeric|regex:/^[1,2]/|',
                'pactiviterisque2' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraison' => 'required|numeric|regex:/^[1,2]/|',
                'pautreraisonlaquelle' => 'required',
                'pcommentaires' => 'required',
                'pppe' => 'required|numeric|max:1',
                'prisque' => 'required|numeric|regex:/^[1,2]/|',
                'pcodeagence' => 'required',
                'pagrement' => 'required',
                ];

                $messages_rule = [
                'pclient.required' => 'pclient requis',
                'pnom.required' => 'pnom requis',
                'pprenom.required' => 'pprenom requis',
                'pprofil.required' => 'pprofil requis',
                'pestimation.required' => 'pestimation requis',
                'pestimationunite.required' => 'pestimationunite requis',
                'pdossierajour.required' => 'pdossierajour requis',
                'psinonpq.required' => 'psinonpq requis',
                'prevenusupaunmontant.required' => 'Les revenus annuels excèdent-ils FCFA 500.000.000 ?',
                'psourcemultiple.required' => 'Est-ce une societe dont les sources de revenus sont multiples et diverses ?',
                'pactiviterisque2.required' => 'Est-ce une societe exerçant une activité classé en risque 2 ?',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraison.required' => 'pautreraison requis',
                'pautreraisonlaquelle.required' => 'pautreraisonlaquelle requis',
                'pcommentaires.required' => 'pcommentaires requis',
                'pppe.required' => ' requis',
                'prisque.required' => 'prisque requis',
                'pcodeagence.required' => 'pcodeagence requis',
                'pagrement.required' => 'pagrement requis',
                ];
                break;

                
        }

        

        $validated = Validator::make($request->all(), $rules, $messages_rule);
        
        $rule_pcoderequete = [
        'pcoderequete' => 'regex:/^[A,U]/|required'
        ];

        $validated_pcoderequete = Validator::make($request->all(), $rule_pcoderequete, $messages = [
        'pcoderequete.required' => 'Le code de la requete est requis',
        ]);


       


        if ($validated_pcoderequete->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated_pcoderequete->errors()]);
        }else{

        
        $rule_typec = [
        'ptypec' => 'regex:/^[P,MG,MS]/|required'
        ];

        $validated_typec = Validator::make($request->all(), $rule_typec, $messages = [
        'ptypec.required' => 'Le type client est requis',
        ]);


        switch ($pcoderequete) {
            case 'A':
             
            if($validated_typec->fails())
            {
                return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated_typec->errors()]);
            }else{


                
                if ($validated->fails()) {
                            return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
                }else{ 

                    $data=array();
                    $data['pclient']=$pclient;
                    $data['typclient']=$ptypec;
                    $data['nom']=$pnom;
                    $data['prenom']=$pprenom;
                    $data['niveauprofil']=$pprofil;
                    $data['estimation']=$pestimation;
                    $data['estimationunite']=$pestimationunite;
                    $data['dossierajour']=$pdossierajour;
                    $data['sinonpq']=$psinonpq;
                    $data['revenusupaumontant']=$prevenusupaunmontant;
                    $data['sourcemultiple']=$psourcemultiple;
                    $data['activiterisque2']=$pactiviterisque2;
                    $data['autreraison']=$pautreraison;
                    $data['autreraisonlaquelle']=$pautreraisonlaquelle;
                    $data['commentaires']=$pcommentaires;
                    $data['ppe']=$pppe;
                    $data['risque']=$prisque;
                    $data['pcodeagence']=$pcodeagence;
                    $data['pagrement']=$pagrement;
                   
                            
                    DB::table('tbl_client')->insert($data);

                    return response()->json([
                        "message"=>"Ajout du client reussie",
                        "SAI_Risque"=>$prisque,
                        "ppe"=>$pppe,
                        "pprofil"=>$pprofil,
                    ],200);

                }
         
            }

            break;


            case 'U':
             
            if($validated_typec->fails())
            {
                return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated_typec->errors()]);
            }else{


                
                

                    $data=array();
                   
                    $data['typclient']=$ptypec;
                    $data['nom']=$pnom;
                    $data['prenom']=$pprenom;
                    $data['niveauprofil']=$pprofil;
                    $data['estimation']=$pestimation;
                    $data['estimationunite']=$pestimationunite;
                    $data['dossierajour']=$pdossierajour;
                    $data['sinonpq']=$psinonpq;
                    $data['revenusupaumontant']=$prevenusupaunmontant;
                    $data['sourcemultiple']=$psourcemultiple;
                    $data['activiterisque2']=$pactiviterisque2;
                    $data['autreraison']=$pautreraison;
                    $data['autreraisonlaquelle']=$pautreraisonlaquelle;
                    $data['commentaires']=$pcommentaires;
                    $data['ppe']=$pppe;
                    $data['risque']=$prisque;
                    $data['pcodeagence']=$pcodeagence;
                    $data['pagrement']=$pagrement;
                    
                            
                    DB::table('tbl_client')
                        ->where('pclient',$pclient)
                        ->update($data);

                    return response()->json([
                        "message"=>"Succes de la mis a jour",
                        "SAI_Risque"=>$prisque,
                        "ppe"=>$pppe,
                        "pprofil"=>$pprofil,
                    ],200);

               
         
            }

            break;

        }
    }

}




    public function index(Request $request)
    {

        $pclient = $request->pclient;
        $typec = $request->typec;

        $rules = [

        'pclient' => 'required|unique:tbl_client',
        'typec' => 'regex:/^[P,MG,MS]/|required'
        ];

        switch ($typec) {
            case 'P':
                $typ_client = 1;
                break;

            default :
                $typ_client = 2;
                break;
        
        }


     $validated = Validator::make($request->all(), $rules);


        if ($validated->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
        }else{ 
        return view('Kyourc')->with(array('pclient' => $pclient, 'typ_client'=>$typ_client, 'typec'=> $typec));
        }
    
        
    }




    public function import_ppe(Request $request)
    {
       
        return view('add_ppe');
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function post_kyourc(Request $request)
    {
    $NUMCLIENT=$request->NUMCLIENT;
    $TYPCLIENT=$request->TYPCLIENT;
    $niveauprofil=$request->niveauprofil;
    $sourcereveu=$request->sourcereveu;
    $estimation=$request->estimation;
    $estimationunite=$request->estimationunite;
    $dossierajour=$request->dossierajour;
    $sinonpq=$request->sinonpq;
    $ppe=$request->ppe;
    $revenusupaunmontant=$request->revenusupaunmontant;
    $sourcemultiple=$request->sourcemultiple;
    $activiterisque2=$request->activiterisque2;
    $autreraison=$request->autreraison;
    $autreraisonlaquelle=$request->autreraisonlaquelle;
    $commentaires=$request->commentaires;

    

    $client=DB::table('tbl_client')
            ->where('pclient',$NUMCLIENT)
            ->first();
    

    if ($client) {
    $data = array();
    
    $data['typclient']=$TYPCLIENT;
    $data['niveauprofil']=$niveauprofil;
    $data['sourcerevenu']=$sourcereveu;
    $data['estimation']=$estimation;
    $data['estimationunite']=$estimationunite;
    $data['dossierajour']=$dossierajour;
    $data['sinonpq']=$sinonpq;
    $data['ppe']=$ppe;
    $data['revenusupaumontant']=$revenusupaunmontant;
    $data['sourcemultiple']=$sourcemultiple;
    $data['activiterisque2']=$activiterisque2;
    $data['autreraison']=$autreraison;
    $data['autreraisonlaquelle']=$autreraisonlaquelle;
    $data['commentaires']=$commentaires;

   
        if ($autreraison == 2 || $revenusupaunmontant == 2 || $activiterisque2 == 2 || $sourcemultiple == 2 || $ppe == 2) {
            $SAI_Risque = 2;
        $data['risque']=$SAI_Risque;

        }else{
            $SAI_Risque = 1;
        $data['risque']=$SAI_Risque;

        }
        
     DB::table('tbl_client')
        ->where('pclient',$NUMCLIENT)
        ->update($data);


            return response()->json([
                    "SAI_Risque"=>$SAI_Risque,
                    "ppe"=>$ppe,
                    "message"=>"Modification des infos du client"
                ]);
    }
    $Estim = $estimation * $estimationunite; 
   
    
    /*dd($NUMCLIENT,$TYPCLIENT,$niveauprofil,$sourcereveu,$estimation,$estimationunite,$dossierajour,$sinonpq,$ppe,
    $revenusupaunmontant,$sourcemultiple,$activiterisque2,$autreraison,$autreraisonlaquelle,$commentaires,$Estim);*/
    $data = array();
    $data['pclient']=$NUMCLIENT;
    $data['typclient']=$TYPCLIENT;
    $data['niveauprofil']=$niveauprofil;
    $data['sourcerevenu']=$sourcereveu;
    $data['estimation']=$estimation;
    $data['estimationunite']=$estimationunite;
    $data['dossierajour']=$dossierajour;
    $data['sinonpq']=$sinonpq;
    $data['ppe']=$ppe;
    $data['revenusupaumontant']=$revenusupaunmontant;
    $data['sourcemultiple']=$sourcemultiple;
    $data['activiterisque2']=$activiterisque2;
    $data['autreraison']=$autreraison;
    $data['autreraisonlaquelle']=$autreraisonlaquelle;
    $data['commentaires']=$commentaires;

   
        if ($autreraison == 2 || $revenusupaunmontant == 2 || $activiterisque2 == 2 || $sourcemultiple == 2 || $ppe == 2) {
            $SAI_Risque = 2;
        $data['risque']=$SAI_Risque;

        }else{
            $SAI_Risque = 1;
        $data['risque']=$SAI_Risque;

        }

     DB::table('tbl_client')->insert($data);


            return response()->json([
                    "SAI_Risque"=>$SAI_Risque,
                    "ppe"=>$ppe
                ]);
    }



    public function get_alerte(Request $request)
    {

        $pagrement = $request->pagrement;

        $rules = [
        'pagrement' => 'required',
        ];


     $validated = Validator::make($request->all(), $rules);


        if ($validated->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
        }else{ 
        

        $alert_count=DB::table('tbl_alert')
            ->where('pagrement',$pagrement)
            ->count();   

        $alerts=DB::table('tbl_alert')
            ->where('pagrement',$pagrement)
            ->get();        

        return response()->json([
            "nbalerte"=>$alert_count,
            "Alertes"=>$alerts
        ]);

        }
    
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function stat_lbc(Request $request)
    {
        $pagrement = $request->pagrement;
        $Pdate1 = $request->Pdate1;
        $Pdate2 = $request->Pdate2;

        $rules = [
        'pagrement' => 'required',
        'Pdate1' => 'required|date',
        'Pdate2' => 'required|date|after_or_equal:Pdate1',
        ];


     $validated = Validator::make($request->all(), $rules);


        if ($validated->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
        }else{ 
        

        //Nombre de personnes politiquement exposées
        $ppe_count=DB::table('tbl_client')
            ->where('ppe',1)
            ->where('pagrement',$pagrement)
            ->whereBetween('date_inscription', [$Pdate1, $Pdate2])
            ->count();   

        //Nombre de comptes ouverts classés risque élevé NIVEAU 1
        $nbrisque1=DB::table('tbl_client')
            ->where('risque',1)
            ->where('pagrement',$pagrement)
            ->whereBetween('date_inscription', [$Pdate1, $Pdate2])
            ->count();


        //Nombre de comptes ouverts classés risque élevé NIVEAU 2
        $nbrisque2=DB::table('tbl_client')
            ->where('risque',2)
            ->where('pagrement',$pagrement)
            ->whereBetween('date_inscription', [$Pdate1, $Pdate2])
            ->count(); 


        //Nombre de transactions suspectes
        $nbsuspectes=DB::table('tbl_operation')
            ->where('pstatutop',1)
            ->where('pagrement',$pagrement)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->count(); 


        //Nombre de transactions en espèces >=15.000.000
        $nbespece=DB::table('tbl_operation')
            ->where('pagrement',$pagrement)
            ->where('pmontantopD','>=',15000000)
            ->orwhere('pmontantopC','>=',15000000)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->where([
                
                ['pmodpaie',1],
                    
            ])  
            ->count(); 

        //Nombre de remboursement de créances en espèces >=5.000.000
        $op='Remboursement';
        $nbrembespece=DB::table('tbl_operation')
            ->where('pagrement',$pagrement)
            ->where('pmontantopC','>=',5000000)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->where([
                
                ['typeop','like','%'.$op.'%'],
                    
            ])  
            ->count(); 


        //Nombre de clients détenant plus d’un compte
        $nbcpte=DB::table('tbl_operation')
            ->select('pclient', 'pnumcompte',
            DB::raw('COUNT(DISTINCT pnumcompte) as number'))
            ->where('pagrement',$pagrement)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->groupBy('pclient','pnumcompte')->get();

        
        $count[]="";
        foreach ($nbcpte as $key => $nbcpt) {
            $count[]= $nbcpt->pclient;   
        }
        
        $vals = array_count_values($count);

        $nbcpt=0;
        foreach ($vals as $key => $val) {
            if ( $val >= 2) {
                $nbcpt++;
            }
        }
        //Nombre de crédits soldés par anticipation
        $ope='Anticipation';
        $nbanticipe=DB::table('tbl_operation')
            ->where('pagrement',$pagrement)
            ->where('pmontantopC','>',0)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->where([
                
                ['typeop','like','%'.$ope.'%'],
                    
            ])  
        ->count();



        //Montant total anticipé
        $oper='Anticipation';
        $mtanticipe=DB::table('tbl_operation')
            ->where('pagrement',$pagrement)
            ->where('pmontantopC','>',0)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->where([
                
                ['typeop','like','%'.$oper.'%'],
                    
            ])  
        ->sum('pmontantopC');


        //Montant des remboursement de créances en espèces >=5.000.000
        $opera='Remboursement';
        $mtrembespece=DB::table('tbl_operation')
            ->where('pagrement',$pagrement)
            ->where('pmontantopC','>=',5000000)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->where([
                
                ['typeop','like','%'.$opera.'%'],
                    
            ])  
        ->sum('pmontantopC');




        //Montant total des transactions suspectes
        $mtsuspectes=DB::table('tbl_operation')
            ->where('pstatutop',1)
            ->where('pagrement',$pagrement)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
        ->sum('pmontantopC');


        //Nombre de transactions en espèces >=15.000.000
        $mtespeceD=DB::table('tbl_operation')
            ->where('pagrement',$pagrement)
            ->where('pmontantopD','>=',15000000)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->where([
                
                ['pmodpaie',1],
                    
            ])  
            ->sum('pmontantopD');

        $mtespeceC=DB::table('tbl_operation')
            ->where('pagrement',$pagrement)
            ->where('pmontantopC','>=',15000000)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->where([
                
                ['pmodpaie',1],
                    
            ])  
            ->sum('pmontantopC');

        $mtespece=$mtespeceC+$mtespeceD;



        //Liste des clients ppe de la période
        $ppe_list=DB::table('tbl_client')
            ->where('ppe',1)
            ->where('pagrement',$pagrement)
            ->whereBetween('date_inscription', [$Pdate1, $Pdate2])
            ->get();   

        //Liste de clients risque1 
        $lrisque1=DB::table('tbl_client')
            ->where('risque',1)
            ->where('pagrement',$pagrement)
            ->whereBetween('date_inscription', [$Pdate1, $Pdate2])
            ->get();


        //Liste de clients risque2 
        $lrisque2=DB::table('tbl_client')
            ->where('risque',2)
            ->where('pagrement',$pagrement)
            ->whereBetween('date_inscription', [$Pdate1, $Pdate2])
            ->get(); 


        //Liste des transactions suspectes 
        $lsuspectes=DB::table('tbl_operation')
            ->where('pstatutop',1)
            ->where('pagrement',$pagrement)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])
            ->get(); 

        //Liste des transactions en espèces >=15.000.000
        $Iespeces=DB::table('tbl_operation')
            ->where([
                
                ['pmodpaie',1],
                ['pagrement',$pagrement]
                    
            ])  
            ->where('pmontantopD','>=',15000000)
            ->ORwhere('pmontantopC','>=',15000000)
            ->whereBetween('pdateop', [$Pdate1, $Pdate2])

            ->get();



        return response()->json([
            "nbppe"=>$ppe_count,
            "nbrisque1"=>$nbrisque1,
            "nbrisque2"=>$nbrisque2,
            "nbsuspectes"=>$nbsuspectes,
            "nbespece"=>$nbespece,
            "nbrembespece"=>$nbrembespece,
            "nbcpte"=>$nbcpt,
            "nbanticipe"=>$nbanticipe,
            "mtanticipe"=>$mtanticipe,
            "mtrembespece"=>$mtrembespece,
            "mtsuspectes"=>$mtsuspectes,
            "mtespece"=>$mtespece,
            "lppe"=>$ppe_list,
            "Irisque1"=>$lrisque1,
            "Irisque2"=>$lrisque2,
            "Isuspectes"=>$lsuspectes,
            "Iespeces"=>$Iespeces,
            
        ]);

        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_photo(Request $request)
    {
        $photo_id = $request->photo_id;

        $rules = [
        'photo_id' => 'required',
        ];


        $validated = Validator::make($request->all(), $rules);


        if ($validated->fails()) {
                    return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
        }else{ 
        
        $file_full_name=$photo_id.'.jpg';
        $photo_path= "photo/";
        $file_url=$photo_path.$file_full_name;
        $file=File::exists($file_url);

        if($file){
             return response()->json([
            "photo"=>$file_url,   
        ]);
         }else{
            return response()->json([
            "message"=>"aucune image trouvée",
        ]);
         }

       

        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }



    public function upload_ppe(Request $request)
   {    

        $rules = [

        'file' => 'required|mimes:xls,xlsx',
        
        ];
        $validated = Validator::make($request->all(), $rules);

        if ($validated->fails()) {
        return response()->json(['status' => 'error', 'messages' => 'Donnees invalides.', 'errors' => $validated->errors()]);
        }else{
        $file = $request->file('file');
        
     
        Excel::import(new PpeImport, $request->file('file')->store('files'));

        return response()->json([
        "message"=>"Importation réussie",
            
        ],200);
        }
        
   }
}
