<?php

namespace Tests\Feature;

use App\Filament\Resources;
use App\Models;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_forms_open_for_imported_records(): void
    {
        $this->actingAs(Models\User::create(['name' => 'A', 'email' => 'a@example.test', 'password' => 'password', 'role' => 'admin']));

        $pub = Models\Publication::create(['type' => 'international_conference', 'section' => 'general', 'title' => 'Paper']);
        $pub->tags()->create(['position' => 1, 'label' => 'Audio', 'background_color' => '#FFBF46']);
        $board = Models\Board::create(['slug' => 'papers', 'name' => 'Papers', 'categories' => ['A', 'B']]);
        $post = Models\Post::create(['board_id' => $board->id, 'title' => 'Hello', 'extra' => ['wr_1' => '2020']]);
        $post->attachments()->create(['original_name' => 'a.jpg', 'path' => 'file/papers/a.jpg']);
        $setting = Models\Setting::create(['key' => 'labels', 'value' => [['label' => 'x', 'suffix' => null]]]);

        Livewire::test(Resources\Publications\Pages\ManagePublications::class)
            ->mountAction(TestAction::make('edit')->table($pub))
            ->assertSchemaStateSet(['title' => 'Paper'])
            ->callMountedAction()
            ->assertHasNoErrors();

        Livewire::test(Resources\Posts\Pages\ManagePosts::class)
            ->mountAction(TestAction::make('edit')->table($post))
            ->callMountedAction()
            ->assertHasNoErrors();

        Livewire::test(Resources\Settings\Pages\ManageSettings::class)
            ->mountAction(TestAction::make('edit')->table($setting))
            ->callMountedAction()
            ->assertHasNoErrors();

        $this->assertSame('Audio', $pub->fresh()->tags->first()->label);
        $this->assertSame([['label' => 'x', 'suffix' => null]], $setting->fresh()->value);
    }
}
