<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Models\Option;
use App\Models\QuizSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user
        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@quiz.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // Create a regular user
        $this->regularUser = User::create([
            'name' => 'Regular User',
            'email' => 'user@quiz.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);
    }

    /**
     * Test guest cannot access admin dashboard.
     */
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect('/login');
    }

    /**
     * Test non-admin user cannot access admin dashboard.
     */
    public function test_non_admin_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->regularUser)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    /**
     * Test admin user can access admin dashboard.
     */
    public function test_admin_user_can_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Admin Dashboard');
    }

    /**
     * Test admin can create a category.
     */
    public function test_admin_can_create_category(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'New Category',
            'description' => 'New Description',
            'icon' => 'code',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'name' => 'New Category',
            'slug' => 'new-category',
            'icon' => 'code',
        ]);
    }

    /**
     * Test admin can update a category.
     */
    public function test_admin_can_update_category(): void
    {
        $category = Category::create([
            'name' => 'Old Name',
            'slug' => 'old-name',
            'description' => 'Old description',
            'icon' => 'planet',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.categories.update', $category), [
            'name' => 'Updated Name',
            'description' => 'Updated description',
            'icon' => 'bulb',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Name',
            'slug' => 'updated-name',
            'icon' => 'bulb',
        ]);
    }

    /**
     * Test admin can delete a category.
     */
    public function test_admin_can_delete_category(): void
    {
        $category = Category::create([
            'name' => 'Delete Me',
            'slug' => 'delete-me',
            'description' => 'Delete description',
            'icon' => 'planet',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    /**
     * Test admin can create a question with options.
     */
    public function test_admin_can_create_question_with_options(): void
    {
        $category = Category::create([
            'name' => 'Coding',
            'slug' => 'coding',
            'description' => 'Programming',
            'icon' => 'code',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.questions.store'), [
            'category_id' => $category->id,
            'difficulty' => 'easy',
            'question_text' => 'What is 1 + 1?',
            'explanation' => 'Simple math',
            'options' => [
                '1',
                '2',
                '3',
                '4',
            ],
            'correct_option' => 1, // index 1 is '2'
        ]);

        $response->assertRedirect(route('admin.questions.index'));

        $this->assertDatabaseHas('questions', [
            'question_text' => 'What is 1 + 1?',
            'difficulty' => 'easy',
        ]);

        $question = Question::where('question_text', 'What is 1 + 1?')->first();

        $this->assertCount(4, $question->options);
        $this->assertTrue($question->options[1]->is_correct);
        $this->assertFalse($question->options[0]->is_correct);
    }

    /**
     * Test admin can update a question and recreate options.
     */
    public function test_admin_can_update_question_and_recreate_options(): void
    {
        $category = Category::create([
            'name' => 'Coding',
            'slug' => 'coding',
            'description' => 'Programming',
            'icon' => 'code',
        ]);

        $question = Question::create([
            'category_id' => $category->id,
            'question_text' => 'Old Question Text',
            'difficulty' => 'medium',
        ]);

        // Create old options
        for ($i = 0; $i < 4; $i++) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => 'Old Option ' . $i,
                'is_correct' => $i === 0,
            ]);
        }

        $response = $this->actingAs($this->admin)->put(route('admin.questions.update', $question), [
            'category_id' => $category->id,
            'difficulty' => 'hard',
            'question_text' => 'New Question Text',
            'explanation' => 'New explanation',
            'options' => [
                'New Option 0',
                'New Option 1',
                'New Option 2',
                'New Option 3',
            ],
            'correct_option' => 2, // index 2 is 'New Option 2'
        ]);

        $response->assertRedirect(route('admin.questions.index'));

        $this->assertDatabaseHas('questions', [
            'id' => $question->id,
            'question_text' => 'New Question Text',
            'difficulty' => 'hard',
        ]);

        $question->refresh();
        $this->assertCount(4, $question->options);
        $this->assertEquals('New Option 2', $question->options->where('is_correct', true)->first()->option_text);
        $this->assertCount(0, Option::where('option_text', 'like', 'Old Option%')->get());
    }

    /**
     * Test admin can delete a question.
     */
    public function test_admin_can_delete_question(): void
    {
        $category = Category::create([
            'name' => 'Coding',
            'slug' => 'coding',
            'description' => 'Programming',
            'icon' => 'code',
        ]);

        $question = Question::create([
            'category_id' => $category->id,
            'question_text' => 'Delete This',
            'difficulty' => 'medium',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.questions.destroy', $question));

        $response->assertRedirect(route('admin.questions.index'));
        $this->assertDatabaseMissing('questions', [
            'id' => $question->id,
        ]);
    }

    /**
     * Test admin can toggle user admin privileges except self.
     */
    public function test_admin_can_toggle_user_admin_privileges_except_self(): void
    {
        // Toggle other user to admin
        $response = $this->actingAs($this->admin)->post(route('admin.users.toggle-admin', $this->regularUser));
        $response->assertRedirect();
        $this->regularUser->refresh();
        $this->assertTrue($this->regularUser->is_admin);

        // Toggle other user back to regular
        $response = $this->actingAs($this->admin)->post(route('admin.users.toggle-admin', $this->regularUser));
        $response->assertRedirect();
        $this->regularUser->refresh();
        $this->assertFalse($this->regularUser->is_admin);

        // Try to toggle self
        $response = $this->actingAs($this->admin)->post(route('admin.users.toggle-admin', $this->admin));
        $response->assertRedirect();
        $this->admin->refresh();
        $this->assertTrue($this->admin->is_admin); // Remains admin
        $response->assertSessionHas('error', 'You cannot toggle your own administrative privileges!');
    }

    /**
     * Test admin cannot delete self.
     */
    public function test_admin_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
        $response->assertSessionHas('error', 'You cannot delete your own account!');
    }

    /**
     * Test admin can delete other user.
     */
    public function test_admin_can_delete_other_user(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->regularUser));
        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $this->regularUser->id]);
    }

    /**
     * Test admin can view sessions history.
     */
    public function test_admin_can_view_sessions_history(): void
    {
        $category = Category::create([
            'name' => 'History',
            'slug' => 'history',
            'description' => 'World history',
            'icon' => 'book',
        ]);

        QuizSession::create([
            'user_id' => $this->regularUser->id,
            'category_id' => $category->id,
            'difficulty' => 'medium',
            'score' => 4,
            'total_questions' => 5,
            'completed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.sessions.index'));
        $response->assertStatus(200);
        $response->assertSee('Play History');
        $response->assertSee('Regular User');
        $response->assertSee('History');
    }
}
