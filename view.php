// ------------------------------------------------------------
// database/migrations/2024_01_01_000000_create_contacts_table.php
// ------------------------------------------------------------
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};


// ------------------------------------------------------------
// app/Models/Contact.php
// ------------------------------------------------------------
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone'];
}


// ------------------------------------------------------------
// app/Http/Controllers/ContactController.php
// ------------------------------------------------------------
<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::orderBy('id')->get();
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.index')->with('success', 'Contact added.');
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.index')->with('success', 'Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact deleted.');
    }
}


// ------------------------------------------------------------
// routes/web.php
// ------------------------------------------------------------
<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::resource('contacts', ContactController::class);


// ------------------------------------------------------------
// resources/views/layouts/app.blade.php
// ------------------------------------------------------------
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Manager</title>
</head>
<body>
    <div style="max-width: 700px; margin: 40px auto; font-family: sans-serif;">
        @if (session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        @yield('content')
    </div>
</body>
</html>


// ------------------------------------------------------------
// resources/views/contacts/index.blade.php
// ------------------------------------------------------------
@extends('layouts.app')

@section('content')
    <h1>Contacts</h1>
    <a href="{{ route('contacts.create') }}">+ Add Contact</a>

    <table border="1" cellpadding="8" style="width: 100%; margin-top: 15px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($contacts as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->phone }}</td>
                    <td>
                        <a href="{{ route('contacts.edit', $contact) }}">Edit</a>
                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this contact?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No contacts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection


// ------------------------------------------------------------
// resources/views/contacts/create.blade.php
// ------------------------------------------------------------
@extends('layouts.app')

@section('content')
    <h1>Add Contact</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf
        <label>Name: <input type="text" name="name" value="{{ old('name') }}"></label><br><br>
        <label>Email: <input type="email" name="email" value="{{ old('email') }}"></label><br><br>
        <label>Phone: <input type="text" name="phone" value="{{ old('phone') }}"></label><br><br>
        <button type="submit">Save</button>
    </form>

    <a href="{{ route('contacts.index') }}">Back to list</a>
@endsection


// ------------------------------------------------------------
// resources/views/contacts/edit.blade.php
// ------------------------------------------------------------
@extends('layouts.app')

@section('content')
    <h1>Edit Contact</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('contacts.update', $contact) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Name: <input type="text" name="name" value="{{ old('name', $contact->name) }}"></label><br><br>
        <label>Email: <input type="email" name="email" value="{{ old('email', $contact->email) }}"></label><br><br>
        <label>Phone: <input type="text" name="phone" value="{{ old('phone', $contact->phone) }}"></label><br><br>
        <button type="submit">Update</button>
    </form>

    <a href="{{ route('contacts.index') }}">Back to list</a>
@endsection
