<h1>Nouveau message du site SoFood Tchad</h1>
<p><strong>Nom :</strong> {{ $contactMessage->name }}</p>
<p><strong>E-mail :</strong> {{ $contactMessage->email }}</p>
<p><strong>Téléphone :</strong> {{ $contactMessage->phone ?: '—' }}</p>
<p><strong>Entreprise :</strong> {{ $contactMessage->company_name ?: '—' }}</p>
<p><strong>Sujet :</strong> {{ $contactMessage->subject }}</p>
<p><strong>Message :</strong></p>
<p>{!! nl2br(e($contactMessage->message)) !!}</p>
