<h1>{{ $welcome_text }}</h1>

<p>Démonstration du moteur de templates — données fictives.</p>

@if(count($names) > 0)
    <ul>
        @foreach($names as $name)
            <li>{{ $name }}</li>
        @endforeach
    </ul>
@else
    <p>Aucun nom à afficher.</p>
@endif
