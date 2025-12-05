<x-layout>
   <form action="{{ route('clients.store') }}" method="POST">
  @csrf
  <h2>Create a New Client</h2>



  <!-- client Name -->
  <label for="name">Client  Name:</label>
  <input 
    type="text" 
    id="name" 
    name="name" 
    value="{{ old('name') }}" 
    required
  >

  <!-- client Phone -->
  <label for="phone">Phone:</label>
  <input
    type="text"
    id="phone"
    name="phone"
    value="{{ old('phone') }}"
    required
  >

  <!-- client Rating -->
  <label for="rating">Client rating (1-10):</label>
  <input 
    type="number" 
    id="rating" 
    name="rating" 
    value="{{ old('rating') }}"
    min="1"
    max="10"
    required
  >

  <!-- ninja Bio -->
  <label for="bio">Biography:</label>
  <textarea
    rows="5"
    id="bio" 
    name="bio" 
    required
  > {{ old('bio') }}</textarea>

  <!-- select a dojo -->
  <label for="project_id">Project:</label>
  <select id="project_id" name="project_id" required>
    <option value="" disabled selected>Select a project</option>
    @foreach(@$projects as $project)
      <option value="{{ $project->id }}">{{ $project->name }} {{$project->id == old('project_id') ? '(selected)' : ''}} </option>
    @endforeach
  </select>

  <button type="submit" class="btn mt-4">Create Client</button>
  <!-- validation errors -->

  @if ($errors->any())
    <div class="">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  
</form>
</x-layout>