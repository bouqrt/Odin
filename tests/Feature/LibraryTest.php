<?php

use App\Models\category;
use App\Models\link;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\UploadedFile;

it('validates ownership of links, categories and tags on both reads and writes', function () {
    [$owner,$other] = User::factory()->count(2)->create();
    $folder = category::create(['name' => 'Dev', 'user_id' => $owner->id]);
    $tag = Tag::create(['name' => 'PHP', 'user_id' => $owner->id]);
    $data = ['title' => 'Laravel', 'url' => 'https://laravel.com', 'category_id' => $folder->id, 'tags' => [$tag->id]];
    $this->actingAs($owner)->post('/links', $data)->assertRedirect('/dashboard');
    $link = link::sole();
    expect($link->tags()->count())->toBe(1);
    $this->get('/links/'.$link->id.'/edit')->assertOk();
    $this->post('/links/'.$link->id.'/favorite')->assertRedirect();
    $this->get('/dashboard?favorite=1&search=PHP')->assertOk()->assertSee('Laravel');
    $this->delete('/categories/'.$folder->id)->assertSessionHasErrors('name');
    $this->actingAs($other)->get('/dashboard?search=Laravel')->assertDontSee('laravel.com');
    $this->get('/links/'.$link->id.'/edit')->assertNotFound();
    $this->post('/links', $data)->assertSessionHasErrors(['category_id', 'tags.0']);
    $this->delete('/tags/'.$tag->id)->assertNotFound();
    $this->delete('/links/'.$link->id)->assertNotFound();
    $this->get('/export')->assertExactJson([]);
    $this->actingAs($owner)->put('/links/'.$link->id, array_merge($data, ['tags' => []]))->assertRedirect();
    expect($link->tags()->count())->toBe(0);
    $this->delete('/links/'.$link->id)->assertRedirect();
    $this->delete('/categories/'.$folder->id)->assertRedirect();
});

it('imports valid JSON once and rejects unsafe URLs before writing', function () {
    $this->actingAs(User::factory()->create());
    $row = ['title' => 'Exemple', 'category' => 'Ressources', 'url' => 'https://example.org', 'tags' => ['a']];
    $upload = fn ($rows) => UploadedFile::fake()->createWithContent('odin.json', json_encode($rows));
    $this->post('/import', ['file' => $upload([$row, array_merge($row, ['url' => 'file:///tmp/x'])])])->assertSessionHasErrors();
    $this->assertDatabaseCount('links', 0);
    $this->post('/import', ['file' => $upload([$row, $row])])->assertRedirect('/dashboard');
    $this->assertDatabaseCount('links', 1);
    $this->get('/export')->assertJsonPath('0.tags.0','a');
});
