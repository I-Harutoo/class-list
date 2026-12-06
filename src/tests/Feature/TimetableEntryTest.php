<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimetableEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_displays_the_entry_form(): void
    {
        $this->get('/entries/create')
            ->assertOk()
            ->assertSee('曜日')
            ->assertSee('時限')
            ->assertSee('授業名')
            ->assertSee('教室');
    }

    public function test_entry_is_saved_and_redirected_to_the_list(): void
    {
        $response = $this->post('/entries', [
            'day' => 1,
            'period' => 2,
            'title' => 'プログラミング',
            'room' => 'A101',
        ]);

        $response->assertRedirect('/entries');
        $this->assertDatabaseHas('timetable_entries', [
            'day' => 1,
            'period' => 2,
            'title' => 'プログラミング',
            'room' => 'A101',
        ]);

        $this->get('/entries')
            ->assertOk()
            ->assertSee('月曜日')
            ->assertSee('プログラミング')
            ->assertSee('A101');
    }
}
