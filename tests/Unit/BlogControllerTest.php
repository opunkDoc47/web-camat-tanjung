<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\Frontend\FrontendController;

class BlogControllerTest extends TestCase
{
    /**
     * Test that the FrontendController can be instantiated.
     */
    public function test_frontend_controller_can_be_instantiated()
    {
        $controller = new FrontendController();
        $this->assertInstanceOf(FrontendController::class, $controller);
    }
}