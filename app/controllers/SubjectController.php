<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Subject;
use App\Helpers\FlashMessage;
use App\Helpers\Redirect;
use App\Helpers\Validator;

/**
 * Subject controller handling subject management
 */
class SubjectController extends Controller
{
    /**
     * Lists all subjects
     */
    public function index(): void
    {
        $this->requireLogin();

        $search = trim($_GET['search'] ?? '');
        $sort = trim($_GET['sort'] ?? 'title');

        $subjectModel = new Subject($this->getDb());
        $result = $subjectModel->read([
            'search' => $search,
            'sort' => $sort
        ]);

        $flash = FlashMessage::get();

        $this->render('subjects/list', [
            'subjects' => $result['subjects'] ?? [],
            'search' => $search,
            'sort' => $sort,
            'flash' => $flash,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Shows the new subject form
     */
    public function new(): void
    {
        $this->requireCatalogAccess();

        $error = '';
        $formData = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['code'] ?? '';
            $title = $_POST['title'] ?? '';
            $unit = $_POST['unit'] ?? '';

            $subjectModel = new Subject($this->getDb());
            $result = $subjectModel->create($code, $title, $unit);

            if ($result['success']) {
                FlashMessage::success('Subject created successfully!');
                Redirect::to('index.php?controller=subject&action=index');
            } else {
                $error = $result['error'];
                $formData = ['code' => $code, 'title' => $title, 'unit' => $unit];
            }
        }

        $this->render('subjects/new', [
            'error' => $error,
            'formData' => $formData,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Shows the edit subject form
     */
    public function edit(): void
    {
        $this->requireCatalogAccess();

        $subjectId = $_GET['id'] ?? '';
        $idValidation = Validator::validateId($subjectId);

        if (!$idValidation['valid']) {
            FlashMessage::error('Invalid subject selected.');
            Redirect::to('index.php?controller=subject&action=index');
        }

        $id = $idValidation['value'];
        $subjectModel = new Subject($this->getDb());
        $readResult = $subjectModel->read(['id' => $id]);

        if (!$readResult['success']) {
            FlashMessage::error($readResult['error']);
            Redirect::to('index.php?controller=subject&action=index');
        }

        $subject = $readResult['subject'];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $code = $_POST['code'] ?? '';
            $title = $_POST['title'] ?? '';
            $unit = $_POST['unit'] ?? '';

            $result = $subjectModel->update($id, $code, $title, $unit);

            if ($result['success']) {
                FlashMessage::success('Subject updated successfully!');
                Redirect::to('index.php?controller=subject&action=index');
            } else {
                $error = $result['error'];
            }
        }

        $this->render('subjects/edit', [
            'subject' => $subject,
            'error' => $error,
            'user' => $this->auth->getCurrentUser()
        ]);
    }

    /**
     * Deletes a subject
     */
    public function delete(): void
    {
        $this->requireCatalogAccess();

        $subjectId = $_GET['id'] ?? '';
        $idValidation = Validator::validateId($subjectId);

        if (!$idValidation['valid']) {
            FlashMessage::error('Invalid subject selected.');
            Redirect::to('index.php?controller=subject&action=index');
        }

        $id = $idValidation['value'];
        $subjectModel = new Subject($this->getDb());
        $result = $subjectModel->delete($id);

        if ($result['success']) {
            FlashMessage::success('Subject deleted successfully!');
        } else {
            FlashMessage::error($result['error']);
        }

        Redirect::to('index.php?controller=subject&action=index');
    }
}
