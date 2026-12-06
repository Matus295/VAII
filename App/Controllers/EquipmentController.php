<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Auth\ChecksRole;

/**
 * Class EquipmentController
 * CRUD operations over the rental equipment (catalogue, detail, add, edit, delete).
 *
 * @package App\Controllers
 */
class EquipmentController extends BaseController
{
    use ChecksRole;

    /**
     * Authorization: browsing (list and detail) is public, every other action (add, edit, save, delete)
     * is allowed only to the admin. Actions that are not listed are admin-only too (deny by default).
     * The check is done on the server, so it works even when the URL is typed directly.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'detail'], true)) {
            return true;
        }

        return $this->isAdmin();
    }

    /**
     * READ: list of all equipment (catalogue).
     */
    public function index(Request $request): Response
    {
        $items = Equipment::getAll(orderBy: '`name` asc');
        $categories = Category::getAllIndexed();

        return $this->html(compact('items', 'categories'));
    }

    /**
     * READ: detail of one piece of equipment, URL: ?c=equipment&a=detail&id=1
     */
    public function detail(Request $request): Response
    {
        $item = $this->findItem($request);
        $category = $item->getCategory();

        return $this->html(compact('item', 'category'));
    }

    /**
     * CREATE: shows an empty form. The category can be preselected by the URL parameter categoryId.
     */
    public function add(Request $request): Response
    {
        $item = new Equipment();
        $categoryId = (int)$request->value('categoryId');
        if ($categoryId > 0) {
            $item->setCategoryId($categoryId);
        }
        $errors = [];
        $categories = Category::getAllIndexed();

        return $this->html(compact('item', 'errors', 'categories'), 'form');
    }

    /**
     * UPDATE: shows the form filled with the data of the existing record.
     */
    public function edit(Request $request): Response
    {
        $item = $this->findItem($request);
        $errors = [];
        $categories = Category::getAllIndexed();

        return $this->html(compact('item', 'errors', 'categories'), 'form');
    }

    /**
     * CREATE + UPDATE: processes the form. A hidden field "id" says whether a new record is created (empty)
     * or an existing one is updated.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        if ($id > 0) {
            $item = Equipment::getOne($id);
            if ($item === null) {
                throw new HttpException(404);
            }
        } else {
            $item = new Equipment();
        }

        $item->setFromRequest($request);
        // foreign key is set explicitly (a non-numeric value would otherwise cause a TypeError)
        $item->setCategoryId((int)$request->post('categoryId') ?: null);
        $item->setName(trim((string)$item->getName()));
        $item->setDescription(trim((string)$item->getDescription()));
        $item->setPricePerDay(str_replace(',', '.', trim((string)$item->getPricePerDay())));

        $errors = $this->validate($item);
        if (!empty($errors)) {
            // form is displayed again with the entered values and error messages
            $categories = Category::getAllIndexed();

            return $this->html(compact('item', 'errors', 'categories'), 'form');
        }

        $item->save();

        // Post/Redirect/Get: the list shows the current state of the data
        return $this->redirect($this->url('equipment.index'));
    }

    /**
     * DELETE: removes the record (only via POST).
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $item = $id > 0 ? Equipment::getOne($id) : null;
        if ($item === null) {
            throw new HttpException(404);
        }
        $item->delete();

        return $this->redirect($this->url('equipment.index'));
    }

    /**
     * Loads the record according to the "id" URL parameter, throws 404 if it does not exist.
     */
    private function findItem(Request $request): Equipment
    {
        $id = (int)$request->value('id');
        $item = $id > 0 ? Equipment::getOne($id) : null;
        if ($item === null) {
            throw new HttpException(404);
        }

        return $item;
    }

    /**
     * Basic server-side validation of the form data.
     *
     * @return string[] error messages (empty array = data are valid)
     */
    private function validate(Equipment $item): array
    {
        $errors = [];

        if ($item->getName() === '') {
            $errors[] = 'Názov je povinný.';
        } elseif (mb_strlen($item->getName()) > 100) {
            $errors[] = 'Názov môže mať najviac 100 znakov.';
        }
        if ($item->getCategoryId() === null || Category::getOne($item->getCategoryId()) === null) {
            $errors[] = 'Vyberte kategóriu zo zoznamu.';
        }
        if (mb_strlen($item->getDescription()) > 2000) {
            $errors[] = 'Popis môže mať najviac 2000 znakov.';
        }
        $price = $item->getPricePerDay();
        if (!is_numeric($price) || (float)$price < 0 || (float)$price > 99999.99) {
            $errors[] = 'Cena za deň musí byť číslo od 0 do 99 999,99.';
        }
        if (!array_key_exists((string)$item->getStatus(), Equipment::STATUSES)) {
            $errors[] = 'Vyberte stav zo zoznamu.';
        }

        return $errors;
    }
}