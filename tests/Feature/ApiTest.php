<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private Gender $gender;

    private Country $country;

    protected function setUp(): void
    {
        parent::setUp();
        $this->gender = Gender::create(['name' => 'Мужской']);
        $this->country = Country::create(['name' => 'Pakistan']);
    }

    private function film(array $attributes = []): Film
    {
        return Film::factory()->create(['country_id' => $this->country->id, ...$attributes]);
    }

    private function user(array $attributes = []): User
    {
        return User::factory()->create(['gender_id' => $this->gender->id, ...$attributes]);
    }

    private function auth(User $user): array
    {
        return ['Authorization' => 'Bearer '.$user->createToken('test')->plainTextToken];
    }

    // ---------- Открытые эндпоинты ----------

    public function test_films_list_has_spec_structure_and_defaults(): void
    {
        $drama = Category::create(['name' => 'Drama']);
        $film = $this->film(['name' => 'Black Mirror', 'year_of_issue' => 2010]);
        $film->categories()->attach($drama->id);
        $user = $this->user();
        Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 4]);
        Review::factory()->approved()->create(['film_id' => $film->id, 'user_id' => $user->id]);
        Review::factory()->create(['film_id' => $film->id, 'user_id' => $user->id]); // не одобрен

        $this->getJson('/api/v1/films')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('page', 1)
            ->assertJsonPath('size', 1)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.name', 'Black Mirror')
            ->assertJsonPath('films.0.country.name', 'Pakistan')
            ->assertJsonPath('films.0.categories.0.name', 'Drama')
            ->assertJsonPath('films.0.ratingAvg', 4.0)
            ->assertJsonPath('films.0.reviewCount', 1)
            ->assertJsonPath('films.0.link_img', null)
            ->assertJsonStructure(['films' => [[
                'id', 'name', 'duration', 'year_of_issue', 'age', 'link_img', 'link_kinopoisk',
                'link_video', 'created_at', 'country' => ['id', 'name'], 'categories', 'ratingAvg', 'reviewCount',
            ]]]);

        $createdAt = $this->getJson('/api/v1/films')->json('films.0.created_at');
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/', $createdAt);
    }

    public function test_films_pagination_sorting_filters_and_search(): void
    {
        $other = Country::create(['name' => 'Japan']);
        $anime = Category::create(['name' => 'Anime']);
        $a = $this->film(['name' => 'Alpha', 'year_of_issue' => 2001]);
        $b = $this->film(['name' => 'Bravo', 'year_of_issue' => 2020]);
        $c = $this->film(['name' => 'Charlie 100%', 'year_of_issue' => 1990, 'country_id' => $other->id]);
        $c->categories()->attach($anime->id);
        $u1 = $this->user();
        $u2 = $this->user();
        Rating::create(['film_id' => $a->id, 'user_id' => $u1->id, 'ball' => 2]);
        Rating::create(['film_id' => $b->id, 'user_id' => $u1->id, 'ball' => 5]);
        Rating::create(['film_id' => $b->id, 'user_id' => $u2->id, 'ball' => 4]);

        $this->getJson('/api/v1/films?page=2&size=2')
            ->assertJsonPath('page', 2)->assertJsonPath('size', 1)->assertJsonPath('total', 3)
            ->assertJsonPath('films.0.name', 'Charlie 100%');

        $this->getJson('/api/v1/films?sortBy=year&sortDir=desc')
            ->assertJsonPath('films.*.name', ['Bravo', 'Alpha', 'Charlie 100%']);

        $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')
            ->assertJsonPath('films.0.name', 'Bravo')
            ->assertJsonPath('films.0.ratingAvg', 4.5);

        $this->getJson("/api/v1/films?country={$other->id}")->assertJsonPath('total', 1);
        $this->getJson("/api/v1/films?category={$anime->id}")->assertJsonPath('films.0.id', $c->id);
        $this->getJson('/api/v1/films?search=rav')->assertJsonPath('films.*.name', ['Bravo']);
        $this->getJson('/api/v1/films?search=%25')->assertJsonPath('films.*.name', ['Charlie 100%']);

        $this->getJson('/api/v1/films?sortBy=duration')->assertStatus(422);
        $this->getJson('/api/v1/films?size=0')->assertStatus(422);
    }

    public function test_deleted_films_are_hidden(): void
    {
        $film = $this->film();
        $film->delete();

        $this->getJson('/api/v1/films')->assertJsonPath('total', 0);
        $this->getJson("/api/v1/films/{$film->id}")->assertNotFound()->assertExactJson(['message' => 'Film not found']);
    }

    public function test_film_details_and_not_found(): void
    {
        $film = $this->film(['name' => 'Black Mirror']);

        $this->getJson("/api/v1/films/{$film->id}")->assertOk()->assertJsonPath('name', 'Black Mirror')
            ->assertJsonMissingPath('data');
        $this->getJson('/api/v1/films/999')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
        $this->getJson('/api/v1/films/abc')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
    }

    public function test_categories_countries_genders(): void
    {
        $action = Category::create(['name' => 'Action']);
        $western = Category::create(['name' => 'Western', 'parent_id' => $action->id]);
        $this->film()->categories()->attach($western->id);

        $this->getJson('/api/v1/categories')->assertOk()
            ->assertJsonPath('categories.0.parentCategory', null)
            ->assertJsonPath('categories.1.parentCategory', ['id' => $action->id, 'name' => 'Action'])
            ->assertJsonPath('categories.1.filmCount', 1);

        $this->getJson('/api/v1/countries')->assertOk()
            ->assertJsonPath('countries.0', ['id' => $this->country->id, 'name' => 'Pakistan', 'filmCount' => 1]);

        $this->getJson('/api/v1/genders')->assertOk()
            ->assertExactJson(['genders' => [['id' => $this->gender->id, 'name' => 'Мужской']]]);
    }

    public function test_film_reviews_return_only_approved(): void
    {
        $film = $this->film();
        $user = $this->user(['fio' => 'Ivanov Ivan']);
        Review::factory()->approved()->create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Very Good!']);
        Review::factory()->create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Hidden']);

        $this->getJson("/api/v1/films/{$film->id}/reviews")->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.message', 'Very Good!')
            ->assertJsonPath('reviews.0.user', ['id' => $user->id, 'fio' => 'Ivanov Ivan']);

        $this->getJson('/api/v1/films/999/reviews')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
    }

    public function test_signup_signin_signout(): void
    {
        $payload = [
            'fio' => 'Ivanov Ivan', 'email' => 'ivanov@ivan.kz', 'password' => 'asdf1234',
            'birthday' => '2006-04-15', 'gender_id' => $this->gender->id,
        ];

        $signup = $this->postJson('/api/v1/auth/signup', $payload)->assertCreated()
            ->assertJsonPath('status', 'success')->assertJsonPath('fio', 'Ivanov Ivan')
            ->assertJsonStructure(['status', 'token', 'id', 'fio']);
        $this->assertNotSame('asdf1234', User::first()->password);

        $this->postJson('/api/v1/auth/signup', $payload)->assertStatus(422)->assertJsonValidationErrors('email');
        $this->postJson('/api/v1/auth/signup', [...$payload, 'email' => 'x@y.kz', 'gender_id' => 99])
            ->assertStatus(422)->assertJsonValidationErrors('gender_id');

        $this->postJson('/api/v1/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'wrong-pass'])
            ->assertUnauthorized()->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);

        $token = $this->postJson('/api/v1/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234'])
            ->assertOk()->assertJsonPath('id', $signup->json('id'))->json('token');

        $this->postJson('/api/v1/auth/signout', [], ['Authorization' => "Bearer $token"])
            ->assertOk()->assertExactJson(['status' => 'success']);
        $this->assertDatabaseCount('personal_access_tokens', 1); // остался только токен регистрации
    }

    // ---------- Закрытые эндпоинты ----------

    public function test_closed_endpoints_require_bearer_token(): void
    {
        $user = $this->user();

        $this->getJson("/api/v1/users/{$user->id}")->assertUnauthorized();
        $this->getJson("/api/v1/users/{$user->id}", ['Authorization' => 'Bearer wrong'])->assertUnauthorized();
        $this->get("/api/v1/users/{$user->id}")->assertUnauthorized()->assertHeader('Content-Type', 'application/json');
    }

    public function test_profile_show_update_delete(): void
    {
        $user = $this->user(['fio' => 'Ivanov Ivan', 'birthday' => '2006-04-15']);
        $other = $this->user(['email' => 'taken@mail.kz']);
        $headers = $this->auth($user);
        Review::factory()->create(['film_id' => $this->film()->id, 'user_id' => $user->id]);

        $this->getJson("/api/v1/users/{$user->id}", $headers)->assertOk()
            ->assertJsonPath('birthday', '2006-04-15')
            ->assertJsonPath('gender', ['id' => $this->gender->id, 'name' => 'Мужской'])
            ->assertJsonPath('reviewCount', 1)->assertJsonPath('ratingCount', 0)
            ->assertJsonMissingPath('password');

        $this->getJson("/api/v1/users/{$other->id}", $headers)->assertForbidden();
        $this->getJson('/api/v1/users/999', $headers)->assertNotFound()->assertExactJson(['message' => 'User not found']);

        $update = ['fio' => 'Petrov Petr', 'email' => 'petrov@mail.kz', 'birthday' => '2000-01-01', 'gender_id' => $this->gender->id];
        $this->putJson('/api/v1/users', [...$update, 'email' => 'taken@mail.kz'], $headers)->assertStatus(422);
        $this->putJson('/api/v1/users', $update, $headers)->assertOk()->assertExactJson(['status' => 'success']);
        $this->assertSame('Petrov Petr', $user->fresh()->fio);

        $this->deleteJson('/api/v1/users', [], $headers)->assertNoContent();
        $this->assertSoftDeleted('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('personal_access_tokens', ['tokenable_id' => $user->id]);
    }

    public function test_user_reviews_crud(): void
    {
        $user = $this->user();
        $headers = $this->auth($user);
        $film = $this->film(['name' => 'Black Mirror']);

        $this->postJson("/api/v1/users/{$user->id}/reviews", ['film_id' => $film->id, 'message' => 'Hi'], $headers)
            ->assertStatus(422)->assertJsonValidationErrors('message');
        $this->postJson("/api/v1/users/{$user->id}/reviews", ['film_id' => 999, 'message' => 'Very Good!'], $headers)
            ->assertStatus(422)->assertJsonValidationErrors('film_id');

        $id = $this->postJson("/api/v1/users/{$user->id}/reviews", ['film_id' => $film->id, 'message' => 'Very Good!'], $headers)
            ->assertCreated()
            ->assertJsonPath('film', ['id' => $film->id, 'name' => 'Black Mirror'])
            ->assertJsonPath('is_approved', 0)
            ->json('id');

        $this->getJson("/api/v1/users/{$user->id}/reviews", $headers)->assertOk()
            ->assertJsonPath('reviews.0.id', $id)->assertJsonPath('reviews.0.message', 'Very Good!');
        $this->getJson('/api/v1/users/999/reviews', $headers)->assertNotFound()->assertExactJson(['message' => 'User not found']);

        $this->deleteJson("/api/v1/users/{$user->id}/reviews/999", [], $headers)
            ->assertNotFound()->assertExactJson(['message' => 'Review not found']);
        $this->deleteJson("/api/v1/users/{$user->id}/reviews/{$id}", [], $headers)->assertNoContent();
        $this->assertSoftDeleted('reviews', ['id' => $id]);
    }

    public function test_user_ratings_crud(): void
    {
        $user = $this->user();
        $headers = $this->auth($user);
        $film = $this->film(['name' => 'Black Mirror']);

        $this->postJson("/api/v1/users/{$user->id}/ratings", ['film_id' => $film->id, 'ball' => 6], $headers)
            ->assertStatus(422)->assertJsonValidationErrors('ball');

        $id = $this->postJson("/api/v1/users/{$user->id}/ratings", ['film_id' => $film->id, 'ball' => 5], $headers)
            ->assertCreated()->assertJsonPath('score', 5)
            ->assertJsonPath('film', ['id' => $film->id, 'name' => 'Black Mirror'])
            ->json('id');

        $this->postJson("/api/v1/users/{$user->id}/ratings", ['film_id' => $film->id, 'ball' => 3], $headers)
            ->assertUnauthorized()->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);

        $this->getJson("/api/v1/users/{$user->id}/ratings", $headers)->assertOk()
            ->assertJsonPath('ratings.0.id', $id)->assertJsonPath('ratings.0.score', 5);

        $this->deleteJson("/api/v1/users/{$user->id}/ratings/999", [], $headers)
            ->assertNotFound()->assertExactJson(['message' => 'Rating not found']);
        $this->deleteJson('/api/v1/users/999/ratings/1', [], $headers)
            ->assertNotFound()->assertExactJson(['message' => 'User not found']);
        $this->deleteJson("/api/v1/users/{$user->id}/ratings/{$id}", [], $headers)->assertNoContent();
        $this->assertDatabaseMissing('ratings', ['id' => $id]);
    }

    public function test_user_cannot_touch_someone_elses_data(): void
    {
        $owner = $this->user();
        $intruder = $this->user();
        $review = Review::factory()->create(['film_id' => $this->film()->id, 'user_id' => $owner->id]);

        $this->deleteJson("/api/v1/users/{$owner->id}/reviews/{$review->id}", [], $this->auth($intruder))->assertForbidden();
        $this->deleteJson("/api/v1/users/{$intruder->id}/reviews/{$review->id}", [], $this->auth($intruder))
            ->assertNotFound()->assertExactJson(['message' => 'Review not found']);
        $this->assertNotSoftDeleted('reviews', ['id' => $review->id]);
    }

    public function test_seeders_run(): void
    {
        $this->seed();
        $this->seed(); // повторный запуск без дублей

        $this->assertDatabaseCount('genders', 2); // сид обновил id=1 из setUp и добавил id=2
        $this->getJson('/api/v1/films')->assertOk()->assertJsonPath('total', 12);
    }
}
