<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Category,Article};
class ArticleTest extends TestCase {use RefreshDatabase;
 public function test_crud_and_validation():void {
 $c=Category::create(['code'=>'T','name'=>'Test']);$data=['reference'=>'ART-T','designation'=>'Test article','category_id'=>$c->id,'unit'=>'U','unit_price'=>'10.50','alert_threshold'=>2,'is_active'=>1];
 $this->post('/articles',$data)->assertRedirect('/articles');$a=Article::firstOrFail();$this->get('/articles')->assertOk()->assertSee('Test article');$this->get('/articles/'.$a->id)->assertOk();$this->post('/articles',$data)->assertSessionHasErrors('reference');$this->post('/articles',array_replace($data,['unit_price'=>-1]))->assertSessionHasErrors('unit_price');$this->put('/articles/'.$a->id,array_replace($data,['is_active'=>0]))->assertRedirect('/articles');$this->assertFalse($a->fresh()->is_active);$this->get('/articles?status=0&search=Test')->assertOk()->assertSee('Test article');$this->delete('/articles/'.$a->id)->assertRedirect('/articles');$this->assertDatabaseMissing('articles',['id'=>$a->id]);$this->get('/articles/'.$a->id)->assertNotFound(); }
}