<h1>Nouvelle demande de distribution</h1>
<p><strong>Entreprise :</strong> {{ $distributorRequest->company_name }}</p>
<p><strong>Contact :</strong> {{ $distributorRequest->contact_name }}</p>
<p><strong>E-mail :</strong> {{ $distributorRequest->email }}</p>
<p><strong>Téléphone :</strong> {{ $distributorRequest->phone }}</p>
<p><strong>Zone :</strong> {{ $distributorRequest->city }}, {{ $distributorRequest->country }}</p>
<p><strong>Projet :</strong></p>
<p>{!! nl2br(e($distributorRequest->message)) !!}</p>
