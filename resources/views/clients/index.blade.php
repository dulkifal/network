<x-layout>
   <h2>
         Clients Page - List of Clients
   </h2>

    <ul>
        @foreach ($clients as $client)
            <li >
              <x-card href="{{route('clients.show', ['client' => $client->id])}}" class="mb-4 block" :highlight="$client->rating > 3">
                <x-slot:header>
                  ID: {{ $client->id }} - Name:
                  {{ $client->name }} 
                </x-slot:header>
                Project: {{ $client->project->name }}
                </x-card>
            </li>
        @endforeach
    </ul>
    {{ $clients->links() }}
</x-layout>