
<x-layout>
   
    <h2>Client Details - ID: {{ $client['id'] }}</h2>
  <div class="bg-gray-200 p-4 rounded">
<p><strong>Skill level:</strong> {{ $client->skill }}</p>
<p><strong>About me:</strong></p>
<p>{{ $client->phone }}</p>
    <p>Rating:
        @for ($i = 0; $i < $client->rating; $i++)
        ★
        @endfor
        @for ($i = $client->rating; $i < 5; $i++)
        ☆
        @endfor
    </div>
</div>
{{-- {{project info --}} 
<div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">
<h3>Project Information</h3>
<p><strong>Project name:</strong> {{ $client->project->name }}</p>
<p><strong>Location:</strong> {{ $client->project->location }}</p>
<p><strong>About the Project:</strong></p>
<p>{{ $client->project->description }}</p>
</div>
    {{-- delete --}}
    <form action="{{ route('clients.destroy', ['client' => $client->id]) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this client?');">Delete Client</button>
    </form>
</x-layout>