<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

/**
 * Class AuthController
 *
 * Authentication: login, registration and logout. The credentials are checked by DbAuthenticator
 * (see App\Auth), this controller only handles the forms.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * All actions of this controller are available to everyone (a visitor has to be able to log in or register).
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Redirects to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Shows the login form (GET) and processes it (POST).
     * After a successful login the admin goes to the admin section, the customer to the home page.
     *
     * @throws Exception
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $email = '';
        $message = null;
        if ($request->isPost()) {
            $email = $this->postString($request, 'email');
            $password = $this->postString($request, 'password');

            if ($this->app->getAuthenticator()->login($email, $password)) {
                // the identity has just been stored in the session, so the user is read again
                $loggedUser = $this->app->getAppUser();
                return $this->redirect($this->url($loggedUser->isAdmin() ? 'admin.index' : 'home.index'));
            }
            // one general message: we do not say whether the e-mail or the password was wrong
            $message = 'Nesprávny e-mail alebo heslo.';
        }

        return $this->html(compact('email', 'message'));
    }

    /**
     * Shows the registration form (GET) and processes it (POST).
     * A new account always gets the role "customer" - the role cannot be chosen in the form.
     *
     * @throws Exception
     */
    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $name = '';
        $email = '';
        $errors = [];
        if ($request->isPost()) {
            $name = trim($this->postString($request, 'name'));
            $email = mb_strtolower(trim($this->postString($request, 'email')));
            $password = $this->postString($request, 'password');
            $passwordAgain = $this->postString($request, 'passwordAgain');

            $errors = $this->validateRegistration($name, $email, $password, $passwordAgain);
            if (empty($errors)) {
                $newUser = new User();
                $newUser->setName($name);
                $newUser->setEmail($email);
                $newUser->setPassword($password); // stored only as a hash
                $newUser->setRole(User::ROLE_CUSTOMER);
                $newUser->setRegistrationDate(date('Y-m-d H:i:s'));
                $newUser->save();

                // the new customer is logged in right away
                $this->app->getAuthenticator()->login($email, $password);
                return $this->redirect($this->url('home.index'));
            }
        }

        return $this->html(compact('name', 'email', 'errors'));
    }

    /**
     * Logs out the current user (destroys the session).
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }

    /**
     * Server-side validation of the registration form.
     *
     * @return string[] error messages (empty array = data are valid)
     * @throws Exception
     */
    private function validateRegistration(string $name, string $email, string $password, string $passwordAgain): array
    {
        $errors = [];

        if ($name === '') {
            $errors[] = 'Meno je povinné.';
        } elseif (mb_strlen($name) > 100) {
            $errors[] = 'Meno môže mať najviac 100 znakov.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 150) {
            $errors[] = 'Zadajte platný e-mail (najviac 150 znakov).';
        } elseif (User::findByEmail($email) !== null) {
            $errors[] = 'Používateľ s týmto e-mailom už existuje.';
        }

        // bcrypt uses only the first 72 bytes of the password, so longer passwords are not allowed
        if (mb_strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Heslo musí mať 8 až 72 znakov.';
        } elseif ($password !== $passwordAgain) {
            $errors[] = 'Heslá sa nezhodujú.';
        }

        return $errors;
    }

    /**
     * Value of a POST field as a string (an array or a missing field, e.g. email[]=x, gives an empty string).
     */
    private function postString(Request $request, string $key): string
    {
        $value = $request->post($key);

        return is_string($value) ? $value : '';
    }
}