<?php
namespace Tests\Feature;
use App\Models\{Comic,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
class ComicApiTest extends TestCase {
    use RefreshDatabase;
    public function test_public_list(): void {
        Comic::factory()->create(['title'=>'Astérix']);
        Comic::factory()->count(9)->create();
        $this->getJson('/api/v1/comics')->assertOk()
            ->assertJsonStructure(['data'=>[['id','title','author','publisher','year','stock','available']]])
            ->assertJsonFragment(['title'=>'Astérix'])->assertJsonCount(10,'data');
    }
    public function test_detail(): void {
        $comic=Comic::factory()->create();
        $this->getJson('/api/v1/comics/'.$comic->id)->assertOk()->assertJsonPath('data.id',$comic->id);
    }
    public function test_missing(): void {
        $this->getJson('/api/v1/comics/999999')->assertNotFound();
    }
    public function test_guest_cannot_create(): void {
        $this->postJson('/api/v1/comics',[])->assertUnauthorized();
    }
    public function test_validation(): void {
        Sanctum::actingAs(User::factory()->create(),['comics:write']);
        $this->postJson('/api/v1/comics',['stock'=>-1])->assertUnprocessable()->assertJsonValidationErrors(['title','stock']);
    }
    public function test_crud(): void {
        Sanctum::actingAs(User::factory()->create(),['comics:write']);
        $data=['title'=>'Watchmen','author'=>'Alan Moore','publisher'=>'DC','year'=>1986,'stock'=>3];
        $id=$this->postJson('/api/v1/comics',$data)->assertCreated()->json('data.id');
        $this->assertDatabaseHas('comics',['id'=>$id,'title'=>'Watchmen']);
        $this->patchJson('/api/v1/comics/'.$id,['stock'=>7])->assertOk()->assertJsonPath('data.stock',7);
        $this->deleteJson('/api/v1/comics/'.$id)->assertNoContent();
        $this->assertDatabaseMissing('comics',['id'=>$id]);
    }
    public function test_missing_ability(): void {
        Sanctum::actingAs(User::factory()->create(),['profile:read']);
        $this->postJson('/api/v1/comics',[])->assertForbidden();
    }
    public function test_real_token_revocation(): void {
    $user=User::factory()->create(['password'=>'Demo1234!']);
    $token=$this->postJson('/api/v1/auth/login',['email'=>$user->email,'password'=>'Demo1234!'])->assertOk()->json('token');
    $this->app['auth']->forgetGuards();
    $this->withToken($token)->deleteJson('/api/v1/auth/logout')->assertOk();
    $this->assertDatabaseCount('personal_access_tokens',0);
    $this->app['auth']->forgetGuards();
    $this->withToken($token)->getJson('/api/v1/user')->assertUnauthorized();
}
    public function test_available_is_false_when_stock_is_zero(): void {
    $comic = Comic::factory()->create(['stock' => 0]);
    $this->getJson('/api/v1/comics/'.$comic->id)->assertOk()->assertJsonPath('data.available', false);
}
}