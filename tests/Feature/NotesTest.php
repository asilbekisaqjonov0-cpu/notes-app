<?php

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('lists notes', function () {
    Note::create(['body' => 'First']);

    $this->get('/notes')->assertOk()
        ->assertInertia(fn ($page) => $page->component('notes/index')->has('notes', 1));
});

it('adds a note', function () {
    $this->post('/notes', ['body' => 'New'])->assertRedirect();

    $this->assertDatabaseHas('notes', ['body' => 'New']);
});

it('edits a note', function () {
    $note = Note::create(['body' => 'Old']);

    $this->put("/notes/{$note->id}", ['body' => 'Changed'])->assertRedirect();

    $this->assertDatabaseHas('notes', ['id' => $note->id, 'body' => 'Changed']);
});

it('deletes a note', function () {
    $note = Note::create(['body' => 'Bye']);

    $this->delete("/notes/{$note->id}")->assertRedirect();

    $this->assertDatabaseMissing('notes', ['id' => $note->id]);
});
