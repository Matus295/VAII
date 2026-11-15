<?php

namespace App\Controllers;

use App\Models\Equipment;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Category;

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
     * Displays the home page with the newest available equipment loaded from the database.
     */
    public function index(Request $request): Response
    {
        $newest = Equipment::getAll("`status` = ?", ['available'], orderBy: '`id` desc', limit: 3);
        $categories = Category::getAllIndexed();

        return $this->html(compact('newest', 'categories'));
    }
}