<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class EquipmentController
 * Handles pages related to the rental equipment (catalogue, equipment detail).
 *
 * For now the content is static; database access will be added in later tasks.
 *
 * @package App\Controllers
 */
class EquipmentController extends BaseController
{
    /**
     * All actions of this controller are available to every user.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * The catalogue page is not implemented yet, so the default action shows the equipment detail.
     */
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('equipment.detail'));
    }

    /**
     * Displays the detail of the equipment (view App/Views/Equipment/detail.view.php).
     */
    public function detail(Request $request): Response
    {
        return $this->html();
    }
}
