<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Program;
use App\Helpers\FlashMessage;
use App\Helpers\Redirect;
use App\Helpers\Validator;

/**
 * Program controller handling program management
 */
class ProgramController extends Controller
{
    /**
     * Lists all programs
     */
    public function index(): void
    {
        $this->requireLogin();

        $search = trim($_GET['search'] ?? '');
        $sort = trim($_GET['sort'] ?? 'title');

        $programModel = new Program($this->getDb());
        $result = $programModel->read([
            'search' => $search,
            'sort' => $sort
        ]);

        $flash = FlashMessage::get();

        $this->render('programs/list', [
            'programs' => $result['programs'] ?? [],
            'search' => $search,
            'sort' => $sort,
            'flash' => $flash,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Shows the new program form
     */
    public function new(): void
    {
        $this->requireCatalogAccess();

        $error = '';
        $formData = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['code'] ?? '';
            $title = $_POST['title'] ?? '';
            $years = $_POST['years'] ?? '';

            $programModel = new Program($this->getDb());
            $result = $programModel->create($code, $title, $years);

            if ($result['success']) {
                FlashMessage::success('Program created successfully!');
                Redirect::to('index.php?controller=program&action=index');
            } else {
                $error = $result['error'];
                $formData = ['code' => $code, 'title' => $title, 'years' => $years];
            }
        }

        $this->render('programs/new', [
            'error' => $error,
            'formData' => $formData,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Shows the edit program form
     */
    public function edit(): void
    {
        $this->requireCatalogAccess();

        $programId = $_GET['id'] ?? '';
        $idValidation = Validator::validateId($programId);

        if (!$idValidation['valid']) {
            FlashMessage::error('Invalid program selected.');
            Redirect::to('index.php?controller=program&action=index');
        }

        $id = $idValidation['value'];
        $programModel = new Program($this->getDb());
        $readResult = $programModel->read(['id' => $id]);

        if (!$readResult['success']) {
            FlashMessage::error($readResult['error']);
            Redirect::to('index.php?controller=program&action=index');
        }

        $program = $readResult['program'];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['code'] ?? '';
            $title = $_POST['title'] ?? '';
            $years = $_POST['years'] ?? '';

            $result = $programModel->update($id, $code, $title, $years);

            if ($result['success']) {
                FlashMessage::success('Program updated successfully!');
                Redirect::to('index.php?controller=program&action=index');
            } else {
                $error = $result['error'];
            }
        }

        $this->render('programs/edit', [
            'program' => $program,
            'error' => $error,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Deletes a program
     */
    public function delete(): void
    {
        $this->requireCatalogAccess();

        $programId = $_GET['id'] ?? '';
        $idValidation = Validator::validateId($programId);

        if (!$idValidation['valid']) {
            FlashMessage::error('Invalid program selected.');
            Redirect::to('index.php?controller=program&action=index');
        }

        $id = $idValidation['value'];
        $programModel = new Program($this->getDb());
        $result = $programModel->delete($id);

        if ($result['success']) {
            FlashMessage::success('Program deleted successfully!');
        } else {
            FlashMessage::error($result['error']);
        }

        Redirect::to('index.php?controller=program&action=index');
    }
}
