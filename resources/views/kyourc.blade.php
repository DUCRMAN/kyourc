<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Know your Customer</title>
        <script src="https://code.jquery.com/jquery-3.5.0.min.js"></script>
        <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css">
	   <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.3/components/comments-forms/comment-form-1/assets/css/comment-form-1.css">
        
    </head>
    <body>
		<!-- Comment Form 1 - Bootstrap Brain Component -->
<section class="bg-light py-3 py-md-5" style="background-color: red;">
  <div class="container">
    <div class="row justify-content-md-center">
      <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">
        <h2 class="mb-4 display-5 text-center">KNOW YOUR KYC</h2>
        <p class="text-secondary mb-5 text-center">Vous avez soumis le client numéro {{$pclient}} qui est de type {{$typec}}. Veuillez vérifiez ces infos avant de continuer</p>
        <hr class="w-50 mx-auto mb-5 mb-xl-9 border-dark-subtle">
      </div>
    </div>
       <?php $message=Session::get('error')?>
    @if($message)
    <div class="sm-6 text-center alert alert-danger alert-block">
      <strong>
         <?php
                                    $message=Session::get('error'); 
                                    if ($message) {
                                      echo $message;
                                      Session::put('error',null);
                                    }

                       ?>
      </strong>

    </div>  
    @endif

  </div>



  <div class="container">
    <div class="row justify-content-lg-center">
      <div class="col-12 col-lg-9">
        <div  class="bg-white border rounded shadow-sm overflow-hidden">

          <form style="background-color:ivory;" action="{{ url('/api/post-kyourc') }}" method="GET">
             {{csrf_field()}}
            <div class="row gy-4 gy-xl-2 p-4 p-xl-5">
              <div class="col-12 col-md-2">
                <label for="fullname" class="form-label">N° Client <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                      <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z" />
                    </svg>
                  </span>
                  <input type="text" class="form-control" id="fullname" value="{{$pclient}}" disabled>
                </div>
              </div>

              <div class="col-12 col-md-4">
                <label for="fullname" class="form-label">Type Client <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                      <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z" />
                    </svg>
                  </span>

                  @if($typec == 'P')
                  <input type="text" class="form-control" id="fullname" value="Personne Physique" disabled>
                  @elseif($typec == 'MS')
                  <input type="text" class="form-control" id="fullname" value="Personne Morale Société" disabled>
                  @elseif($typec == 'MG')
                  <input type="text" class="form-control" id="fullname" value="Personne Morale Groupement" disabled>
                  @endif  

                </div>
              </div>

              <input type="hidden" name="NUMCLIENT" class="form-control" id="fullname" value="{{$pclient}}" required>
              <input type="hidden" name="TYPCLIENT" class="form-control" id="fullname" value="{{$typec}}" required>


              <div class="col-12 col-md-6">
                <label for="fullname" class="form-label">Niveau de profil attribué au client<span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                      <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z" />
                    </svg>
                  </span>
                   <select class="form-control" name="niveauprofil" required>
                  	<option value="Client Normal">Client Normal</option>
                  	<option value="Client à distance">Client à distance</option>
                  	<option value="Client politiquement">Client politiquement exposé</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <label for="comment" class="form-label">Source de revenus <span class="text-danger">*</span></label>
                <textarea name="sourcerevenu" class="form-control" id="comment" rows="3" required></textarea>
              </div>
              <div class="col-12 col-md-8">
                <label for="email" class="form-label">Estimation de revenu <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cash-stack" viewBox="0 0 16 16">
					  <path d="M1 3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1zm7 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/>
					  <path d="M0 5a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V7a2 2 0 0 1-2-2z"/>
					</svg>
                  </span>
                  <input type="number" name="estimation" id="revenu" class="form-control revenu" required>
                </div>
              </div>

               <div class="col-12 col-md-4">
                 <label for="email" class="form-label">Mensuel / Annuel <span class="text-danger">*</span></label> 
                <div class="input-group">
                   <span class="input-group-text">
                   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
					  <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
					  <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
					</svg>
                  </span> 
                  <select class="form-control" id="quantity" name="estimationunite" required>
                    <option label="Veuillez selectionner" value=""></option>
                  	<option value="1">Mensuel</option>
                  	<option value="12">Annuel</option>
                  </select>
                 
                </div>
              </div>
              <div class="col-12 col-md-8">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   Dossier d'ouverture de compte à jour &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  </span>
                  <select name="dossierajour" class="form-control" name="" required>
                  	<option value="1">Non</option>
                  	<option value="2">Oui</option>
                  </select>
                </div>
              </div>

              
              <div class="col-12 col-md-12">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   Si non pourquoi ?
                  </span>
                  <input type="text" class="form-control" name="sinonpq">
                </div>
              </div>

              <div class="col-12 col-md-12">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   S'agit-il d'une personne politiquement exposée ou un de ses proches
                  </span>
                  <select class="form-control" name="ppe" required>
                  	<option value="1">Non</option>
                  	<option value="2">Oui</option>
                  </select>
                </div>
              </div>

              @if($typ_client == 1)
              <div class="col-12 col-md-12">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   S'agit-il d'un salarié dont les revenus annuels excèdent FCFA 75.000.000 ?
                  </span>
                  <select id="result" class="form-control" name="revenusupaunmontant" required>
                  	<option value="1">Non</option>
                  	<option value="2">Oui</option>
                  </select>
                </div>
              </div>
              @else
              <div class="col-12 col-md-12">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   S'agit-il d'une entité dont le chiffre d'affaire excède les FCFA 500.000.000 ?
                  </span>
                  <select id="result" class="form-control" name="revenusupaunmontant" required>
                  	<option value="1">Non</option>
                  	<option value="2">Oui</option>
                  </select>
                </div>
              </div>
              @endif


              @if($typ_client == 1)
              <div class="col-12 col-md-12">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   S'agit-il d'une personne dont les sources de revenus sont multiples et diverses ?
                  </span>
                  <select class="form-control" name="sourcemultiple" required>
                  	<option value="1">Non</option>
                  	<option value="2">Oui</option>
                  </select>
                </div>
              </div>
              @else
              <div class="col-12 col-md-12">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   S'agit-il d'une organisation aux sources de revenus multiples et diverses ?
                  </span>
                  <select class="form-control" name="sourcemultiple" required>
                  	<option value="1">Non</option>
                  	<option value="2">Oui</option>
                  </select>
                </div>
              </div>
              @endif


               @if($typ_client == 1)
               <div class="col-12 col-md-9">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   S'agit-il d'une personne exerçant une activité classé en risque 2 ?
                  </span>
                  <select class="form-control" name="activiterisque2" required>
                    <option value="1">Non</option>
                    <option value="2">Oui</option>
                  </select>
                </div>
              </div>
              @else
              <div class="col-12 col-md-9">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   S'agit-il d'une société exerçant une activité classé en risque 2 ?
                  </span>
                  <select class="form-control" name="activiterisque2" required>
                    <option value="1">Non</option>
                    <option value="2">Oui</option>
                  </select>
                </div>
              </div>
              @endif


               <div class="col-12 col-md-9">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   Existe-t-il une raison de classer en risque 2 ?
                  </span>
                  <select class="form-control" name="autreraison" required>
                    <option value="1">Non</option>
                    <option value="2">Oui</option>
                  </select>
                </div>
              </div>
             

              <div class="col-12 col-md-12">
                <label for="website" class="form-label"></label>
                <div class="input-group">
                  <span class="input-group-text">
                   Laquelle ?
                  </span>
                  <input type="text" class="form-control" name="autreraisonlaquelle">
                </div>
              </div>

              <div class="col-12">
                <label for="comment" class="form-label"> Commentaires <span class="text-danger"></span></label>
                <textarea name="commentaires" class="form-control" id="comment" rows="3" ></textarea>
              </div>


              
              <!-- <div class="col-12">
                <input class="form-check-input" type="checkbox" value="" id="savecheck">
                <label class="form-check-label" for="savecheck">
                  Save my data in this browser for the next time I comment.
                </label>
              </div> -->
              <div class="col-12">
                <div class="d-grid">
                  <button class="btn btn-primary btn-lg" type="submit">Enregistrer</button>
                </div>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>

 <script src="https://code.jquery.com/jquery-3.5.0.min.js"></script>
<script>



const input = document.getElementById('revenu');
input.addEventListener('change', function handleChange(eventrevenu) {
  let revenu = eventrevenu.target.value;
 

  const select = document.getElementById('quantity');
select.addEventListener('change', function handleSelect(eventquantity) {
  let quantity = select.options[select.selectedIndex].value;
   

    let estim = revenu * quantity;

    var typ_client = <?php echo $typ_client; ?>;

  if (typ_client == 1) {

    if (estim > 75000000 ) {
      $('#result').val('2');  
    }else{
      $('#result').val('1'); 
    }
  }

  if (typ_client == 2) {

    if (estim > 500000000 ) {
      $('#result').val('2');  
    }else{
      $('#result').val('1'); 
    }
  }


    console.log(revenu, quantity, estim);

});



});
  









</script>

</body>
</html>
