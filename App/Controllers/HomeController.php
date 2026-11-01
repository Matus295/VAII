<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Handles the public home page of the GearRent application.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * All actions of this controller are available to every user.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays the home page (placeholder content inside the common layout).
     */
    public function index(Request $request): Response
    {
        return $this->html();
    }
}
