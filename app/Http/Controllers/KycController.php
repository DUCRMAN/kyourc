<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect; 
use App\Http\Requests;
use Session;
use DB;
use File;
use Carbon\Carbon;

session_start();

class KycController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    $sourcerevenu=$request->sourcerevenu;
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

    $Estim = $estimation * $estimationunite; 
    
    
    /*dd($NUMCLIENT,$TYPCLIENT,$niveauprofil,$sourcereveu,$estimation,$estimationunite,$dossierajour,$sinonpq,$ppe,
    $revenusupaunmontant,$sourcemultiple,$activiterisque2,$autreraison,$autreraisonlaquelle,$commentaires,$Estim);*/

    if ($autreraison == 2 || $revenusupaunmontant == 2 || $activiterisque2 == 2 || $sourcemultiple == 2 || $ppe == 2) {
        $SAI_Risque = 2;
    }else{
        $SAI_Risque = 1;
    }
        return response()->json([
                "SAI_Risque"=>$SAI_Risque,
                "ppe"=>$ppe
            ]);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
}
