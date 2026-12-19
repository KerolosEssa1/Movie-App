@extends("layouts.master")


@section("page_title", "Home - CineVerse")
@section("content")


     <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-base-300 via-base-200 to-base-300 border border-base-content/10 p-8 sm:p-12 shadow-2xl">
      <div class="max-w-2xl space-y-4">
        <span class="badge badge-primary font-semibold tracking-wider uppercase text-xs">Film Archive</span>
        <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-base-content">
          Explore Cinema &amp; Casts
        </h1>
        <p class="text-base-content/70 text-base sm:text-lg">
          Browse comprehensive film details, uncover talented actors, and read authentic community reviews.
        </p>
        <div class="pt-2">
          <label for="add-movie-modal" class="btn btn-primary gap-2 shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New Movie
          </label>
        </div>
      </div>
    </div>

    <!-- Search & Filters -->
    <div class="flex flex-col sm:flex-row gap-4 items-center justify-between bg-base-200/60 p-4 rounded-xl border border-base-300">
      <form action="home.html" method="GET" class="flex flex-wrap flex-1 gap-3 w-full">
        <label class="input flex-1 min-w-[200px]">
          <svg class="w-5 h-5 text-base-content/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input type="text" name="search" placeholder="Search movie title..." class="grow" />
        </label>

        <select name="actor" class="select min-w-[180px]">
          <option value="">All Actors</option>
          <option value="1">Leonardo DiCaprio</option>
          <option value="2">Cillian Murphy</option>
          <option value="3">Matthew McConaughey</option>
          <option value="4">Florence Pugh</option>
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="home.html" class="btn btn-ghost">Reset</a>
      </form>
    </div>
    <!-- Movies Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <!-- Movie Card 1 -->
      @forelse($movies as $movie)
            <div class="card bg-base-200 border border-base-300 shadow-md hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col h-full overflow-hidden">
        <figure class="relative aspect-[2/3] overflow-hidden bg-base-300">
          <img src="{{ $movie->poster_image }}" alt="{{ $movie->title }}" class="w-full h-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
          <span class="absolute top-3 right-3 badge badge-primary font-bold shadow-md">{{ $movie->year }}</span>
        </figure>
        <div class="card-body p-4 flex flex-col justify-between flex-1">
          <div class="space-y-2">
            @foreach(json_decode($movie->genres) as $genre)
              <span class="badge badge-neutral badge-xs">{{ trim($genre) }}</span>
            @endforeach
            
            <h2 class="card-title text-lg font-bold leading-tight line-clamp-1" title="Inception">{{ $movie->title }}</h2>
            <p class="text-xs text-base-content/60">Dir. <span class="font-medium text-base-content/80">{{ $movie->director }}</span></p>
            <p class="text-xs text-base-content/70 line-clamp-2">
                {{ $movie->description }}
            </p>
          </div>
          <div class="card-actions pt-3 mt-auto">
            <a href="{{ route("movie",['id' => $movie->id]) }}" class="btn btn-primary btn-sm w-full font-semibold">View Movie</a>
          </div>
        </div>
      </div>
      
      @empty

    <div class="col-span-full py-16 text-center bg-base-200/50 rounded-2xl border border-dashed border-base-300">
        <span class="text-4xl">🍿</span>
        <h3 class="mt-3 text-lg font-bold">No movies found</h3>
        <p class="text-sm text-base-content/60 mt-1">Try adjusting your search criteria or add a new movie.</p>
      </div>
      @endforelse

      <!-- Empty State (use in Blade)
      <div class="col-span-full py-16 text-center bg-base-200/50 rounded-2xl border border-dashed border-base-300">
        <span class="text-4xl">🍿</span>
        <h3 class="mt-3 text-lg font-bold">No movies found</h3>
        <p class="text-sm text-base-content/60 mt-1">Try adjusting your search criteria or add a new movie.</p>
      </div>
      -->
      {{ $movies->links() }}
    </div>
  </main>

  <!-- Add Movie Modal (DaisyUI Checkbox Modal - Zero JS) -->
  <input type="checkbox" id="add-movie-modal" class="modal-toggle" />
  <div class="modal" role="dialog">
    <div class="modal-box max-w-2xl bg-base-200 border border-base-300 shadow-2xl">
      <h3 class="font-bold text-2xl mb-4">Add New Movie</h3>
      <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Title *</legend>
            <input type="text" name="title" required class="input w-full" placeholder="e.g. Interstellar" />
          </fieldset>
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Year *</legend>
            <input type="number" name="year" required min="1888" max="2100" class="input w-full" placeholder="e.g. 2014" />
          </fieldset>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Director *</legend>
            <input type="text" name="director" required class="input w-full" placeholder="e.g. Christopher Nolan" />
          </fieldset>
          <fieldset class="fieldset">
            <legend class="fieldset-legend">Genres (comma-separated) *</legend>
            <input type="text" name="genres" required class="input w-full" placeholder="Sci-Fi, Adventure, Drama" />
          </fieldset>
        </div>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">YouTube Trailer Link *</legend>
          <input type="url" name="trailer_link" required class="input w-full" placeholder="https://www.youtube.com/watch?v=..." />
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Description *</legend>
          <textarea name="description" required rows="3" class="textarea w-full" placeholder="Short movie summary..."></textarea>
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Cast / Actors</legend>
          <div class="flex flex-wrap gap-2 max-h-36 overflow-y-auto p-3 bg-base-300/50 rounded-lg border border-base-300">
            @foreach($actors as $actor)
            <label class="cursor-pointer flex items-center gap-2 bg-base-100 px-3 py-1.5 rounded-lg border border-base-300 hover:border-primary">
              <input type="checkbox" name="actors[]" value="{{ $actor->id }}" class="checkbox checkbox-xs checkbox-primary" />
              <span class="text-xs">{{ $actor->name }}</span>
            </label>
            @endforeach
          </div>
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Poster Image</legend>
          <input type="file" name="image" accept="image/*" class="file-input w-full" />
        </fieldset>

        <div class="modal-action">
          <label for="add-movie-modal" class="btn btn-ghost">Cancel</label>
          <button type="submit" class="btn btn-primary">Save Movie</button>
        </div>
      </form>
    </div>
    <label class="modal-backdrop" for="add-movie-modal">Close</label>
  </div>


@endsection