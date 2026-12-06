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
 * Class CategoryController
 * CRUD operations over equipment categories. Category is in a 1:N relation with Equipment
 * (one category has many pieces of equipment, each piece of equipment belongs to one category).
 *
 * @package App\Controllers
 */
class CategoryController extends BaseController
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
     * READ: list of all categories with the number of equipment in each of them.
     */
    public function index(Request $request): Response
    {
        return $this->html($this->listData());
    }

    /**
     * READ: detail of one category together with its equipment (the relation 1:N),
     * URL: ?c=category&a=detail&id=1
     */
    public function detail(Request $request): Response
    {
        $category = $this->findCategory($request);
        $items = $category->getEquipment();

        return $this->html(compact('category', 'items'));
    }

    /**
     * CREATE: shows an empty form.
     */
    public function add(Request $request): Response
    {
        $category = new Category();
        $errors = [];

        return $this->html(compact('category', 'errors'), 'form');
    }

    /**
     * UPDATE: shows the form filled with the data of the existing record.
     */
    public function edit(Request $request): Response
    {
        $category = $this->findCategory($request);
        $errors = [];

        return $this->html(compact('category', 'errors'), 'form');
    }

    /**
     * CREATE + UPDATE: processes the form (hidden field "id" is empty for a new record).
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        if ($id > 0) {
            $category = Category::getOne($id);
            if ($category === null) {
                throw new HttpException(404);
            }
        } else {
            $category = new Category();
        }

        $category->setFromRequest($request);
        $category->setName(trim((string)$category->getName()));
        $category->setDescription(trim((string)$category->getDescription()));

        $errors = $this->validate($category);
        if (!empty($errors)) {
            return $this->html(compact('category', 'errors'), 'form');
        }

        $category->save();

        return $this->redirect($this->url('category.index'));
    }

    /**
     * DELETE: removes the category (only via POST). A category which still contains equipment cannot be deleted,
     * because of the foreign key equipment.category_id; the user is told to move or delete the equipment first.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $category = $id > 0 ? Category::getOne($id) : null;
        if ($category === null) {
            throw new HttpException(404);
        }

        $count = Equipment::getCount('`category_id` = ?', [$category->getId()]);
        if ($count > 0) {
            $error = sprintf(
                'Kategóriu „%s“ nie je možné zmazať, obsahuje vybavenie (%d). Najprv ho presuňte do inej kategórie alebo zmažte.',
                $category->getName(),
                $count
            );

            return $this->html(array_merge($this->listData(), ['error' => $error]), 'index');
        }

        $category->delete();

        return $this->redirect($this->url('category.index'));
    }

    /**
     * Data for the list view: categories and the number of equipment in each of them (one query for all).
     */
    private function listData(): array
    {
        $categories = Category::getAllIndexed();
        $counts = [];
        foreach (Equipment::getAll() as $item) {
            $counts[$item->getCategoryId()] = ($counts[$item->getCategoryId()] ?? 0) + 1;
        }

        return ['categories' => $categories, 'counts' => $counts, 'error' => null];
    }

    /**
     * Loads the record according to the "id" URL parameter, throws 404 if it does not exist.
     */
    private function findCategory(Request $request): Category
    {
        $id = (int)$request->value('id');
        $category = $id > 0 ? Category::getOne($id) : null;
        if ($category === null) {
            throw new HttpException(404);
        }

        return $category;
    }

    /**
     * Basic server-side validation of the form data.
     *
     * @return string[] error messages (empty array = data are valid)
     */
    private function validate(Category $category): array
    {
        $errors = [];

        if ($category->getName() === '') {
            $errors[] = 'Názov je povinný.';
        } elseif (mb_strlen($category->getName()) > 50) {
            $errors[] = 'Názov môže mať najviac 50 znakov.';
        } else {
            // the name is unique (also enforced by a UNIQUE key in the DB)
            $same = Category::getAll('`name` = ?', [$category->getName()]);
            foreach ($same as $other) {
                if ($other->getId() !== $category->getId()) {
                    $errors[] = 'Kategória s takýmto názvom už existuje.';
                    break;
                }
            }
        }
        if (mb_strlen($category->getDescription()) > 1000) {
            $errors[] = 'Popis môže mať najviac 1000 znakov.';
        }

        return $errors;
    }
}