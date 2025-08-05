@extends('layout.dashboard')

@section('resep')

  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

<a href="{{ route('reseps.create') }}"
   style="display: inline-block;
          background-color: #ff5722;
          color: white;
          padding: 0.5rem 1.25rem;
          border-radius: 12px;
          font-weight: 600;
          box-shadow: 0 4px 6px rgba(0,0,0,0.1);
          text-decoration: none;
          transition: background-color 0.3s;"
   onmouseover="this.style.backgroundColor='#e64a19'"
   onmouseout="this.style.backgroundColor='#ff5722'">
  ➕ Add Recipe
</a>

  <div class="table-wrapper">
    <table class="resep-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Recipe</th>
          <th>Date</th>
          <th>By</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($resep as $index => $r)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $r->title }}</td>
            <td>{{ $r->content }}</td>
            <td>{{ \Carbon\Carbon::parse($r->date)->format('d M Y') }}</td>
            <td>{{ $r->by }}</td>
            <td><a href="{{route('reseps.edit', $r->id)}}">edit</a>
            
                    <form action="{{route('reseps.delete', $r->id)}}" method="post"
                        onsubmit="return confirm('Apakah akan dihapus');"> 
                        <!-- logic untuk delete dari id yg dipilih dan alert untuk peringatan delete -->
                        @csrf
                        @method('DELETE')
                        <!-- memanggil method delete -->
                        <button type="submit">Delete</button>
                    </form>
                </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">No recipe found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@section('css.tableresep')
<link rel="stylesheet" href="{{ asset('style/tableresep.css') }}">
@endsection
