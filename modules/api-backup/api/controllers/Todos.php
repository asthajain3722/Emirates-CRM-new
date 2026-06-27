<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require __DIR__ . '/REST_Controller.php';

/**
 * Todos API Controller
 *
 * Wraps the per-staff todo functionality exposed by
 * application/controllers/admin/Todo.php and application/models/Todo_model.php.
 * Every operation is scoped to the current staff (tblstaff.staffid = X-User-Id);
 * a user can only read/modify their own todos, matching the model's built-in
 * staffid WHERE clause.
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 */
class Todos extends REST_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model');
        $this->load->model('todo_model');
    }

    /**
     * Ensure the todo with $id belongs to the current staff user.
     * Admins have no bypass here — the MVC model itself scopes by staffid.
     */
    private function assert_todo_access($id)
    {
        $staff_id = (int) get_staff_user_id();

        $this->db->reset_query();
        $this->db->cache_off();
        $this->db->select('staffid');
        $this->db->where('todoid', (int) $id);
        $row = $this->db->get(db_prefix() . 'todos')->row();

        if (!$row) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Todo not found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        if ((int) $row->staffid !== $staff_id) {
            $this->response([
                'status'  => FALSE,
                'message' => 'You do not have permission to access this todo.'
            ], REST_Controller::HTTP_FORBIDDEN);
        }
    }

    /**
     * @api {get} api/todos/data/:id Get todo (single or all)
     * @apiName GetTodo
     * @apiGroup Todo
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam  {Number} [id] Optional todo ID. If omitted, returns every
     *                         todo owned by the current staff (all statuses).
     *
     * @apiSuccess {Object|Array} todo(s) Todo row(s) belonging to the staff.
     */
    public function data_get($id = '')
    {
        if (!empty($id)) {
            if (!is_numeric($id)) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'Invalid Todo ID'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
            $this->assert_todo_access($id);

            $todo = $this->todo_model->get($id);
            if (!$todo) {
                $this->response([
                    'status'  => FALSE,
                    'message' => 'Todo not found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
            $this->response($todo, REST_Controller::HTTP_OK);
        }

        // No id — Todo_model::get('') auto-scopes by get_staff_user_id().
        $todos = $this->todo_model->get();

        if ($todos && count($todos) > 0) {
            $this->response($todos, REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => 'No todos found.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {post} api/todos/data Add a Todo
     * @apiName PostTodo
     * @apiGroup Todo
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {String} description Mandatory description of the todo.
     * @apiParam {Number} [finished=0] Optional finished flag (0 / 1).
     *
     * @apiSuccess {Boolean} status  Request status.
     * @apiSuccess {String}  message Todo added successfully.
     * @apiSuccess {Number}  todoid  ID of the newly created todo.
     */
    public function data_post()
    {
        $this->form_validation->set_rules('description', 'Description', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => FALSE,
                'error'   => $this->form_validation->error_array(),
                'message' => validation_errors()
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $data = [
            'description' => $this->input->post('description', TRUE),
            'finished'    => (int) $this->input->post('finished', TRUE),
        ];

        // Todo_model::add() auto-assigns staffid = get_staff_user_id() and
        // dateadded. Response includes the inserted ID.
        $todo_id = $this->todo_model->add($data);

        if ($todo_id) {
            $this->response([
                'status'  => TRUE,
                'message' => 'Todo added successfully.',
                'todoid'  => (int) $todo_id
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => 'Todo add fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {put} api/todos/data/:id Update a Todo
     * @apiName PutTodo
     * @apiGroup Todo
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam  {Number} id            Todo unique ID.
     * @apiParam  {String} [description] Updated description.
     * @apiParam  {Number} [finished]    Finished flag (0 / 1). When 1,
     *                                  datefinished is stamped automatically.
     *
     * @apiDescription Supports JSON, x-www-form-urlencoded, and multipart/form-data
     *                 bodies so Postman can send any mode.
     */
    public function data_put($id = '')
    {
        if (empty($id) || !is_numeric($id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Todo ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_todo_access($id);

        // Parse raw PUT body — mirrors Leads::data_put() so JSON/urlencoded/
        // multipart all work.
        $content_type = (string) $this->input->server('CONTENT_TYPE', TRUE);
        $raw          = file_get_contents("php://input");
        $parsed       = [];

        if (stripos($content_type, 'application/json') !== false) {
            $decoded = json_decode($this->security->xss_clean($raw), true);
            $parsed  = is_array($decoded) ? $decoded : [];
        } elseif (stripos($content_type, 'multipart/form-data') !== false) {
            $parsed = $this->_parse_multipart_body($raw, $content_type);
        } else {
            parse_str($raw, $parsed);
        }

        if (empty($parsed)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Data Not Acceptable OR Not Provided'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        // Whitelist the updatable fields.
        $allowed = ['description', 'finished', 'item_order'];
        $update  = [];
        foreach ($allowed as $field) {
            if (array_key_exists($field, $parsed)) {
                $update[$field] = $parsed[$field];
            }
        }

        if (empty($update)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'No valid fields provided for update.'
            ], REST_Controller::HTTP_NOT_ACCEPTABLE);
        }

        // When toggling finished, also stamp/clear datefinished to match
        // Todo_model::change_todo_status() behaviour.
        if (isset($update['finished'])) {
            $update['finished']     = (int) $update['finished'];
            $update['datefinished'] = $update['finished'] === 1 ? date('Y-m-d H:i:s') : NULL;
        }

        // Todo_model::update() wraps description in nl2br() and runs the
        // UPDATE. It returns false when affected_rows === 0 (no changes),
        // which shouldn't be treated as a hard error.
        $success  = $this->todo_model->update($id, $update);
        $db_error = $this->db->error();

        if ($success || (int) $db_error['code'] === 0) {
            $this->response([
                'status'  => TRUE,
                'message' => 'Todo updated successfully.'
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => 'Todo update fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {delete} api/todos/data/:id Delete a Todo
     * @apiName DeleteTodo
     * @apiGroup Todo
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} id Todo unique ID.
     */
    public function data_delete($id = '')
    {
        if (empty($id) || !is_numeric($id)) {
            $this->response([
                'status'  => FALSE,
                'message' => 'Invalid Todo ID'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

        $this->assert_todo_access($id);

        $output = $this->todo_model->delete_todo_item($id);

        if ($output === TRUE) {
            $this->response([
                'status'  => TRUE,
                'message' => 'Todo deleted successfully.'
            ], REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => 'Todo delete fail.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * @api {get} api/todos/listing Get paginated todos
     * @apiName GetTodosListing
     * @apiGroup Todo
     *
     * @apiHeader {String} Authorization Shared API access token.
     * @apiHeader {Number} X-User-Id     Current staff ID.
     *
     * @apiParam {Number} [finished=0]  0 = open/unfinished, 1 = finished.
     * @apiParam {Number} [page=0]      Zero-based page index. Page size is
     *                                  controlled by `todos_limit` hook (10 by default).
     * @apiParam {Number} [team=0]      1 = return todos of every member of the
     *                                  current staff's team (uses get_team_todo_items).
     *
     * @apiSuccess {Array} todos Formatted todo rows for the current page.
     */
    public function listing_get()
    {
        $finished = (int) $this->input->get('finished', TRUE);
        $page     = $this->input->get('page', TRUE);
        $team     = (int) $this->input->get('team', TRUE);

        // Todo_model::get_todo_items()/get_team_todo_items() look at
        // $this->input->post('todo_page') to decide whether to apply the
        // offset. Since our API uses GET, inject it into $_POST so the
        // existing model code paginates correctly.
        if ($page !== NULL && $page !== '') {
            $_POST['todo_page'] = (int) $page;
        }

        if ($team === 1) {
            $todos = $this->todo_model->get_team_todo_items($finished, $page);
        } else {
            $todos = $this->todo_model->get_todo_items($finished, $page);
        }

        if ($todos && count($todos) > 0) {
            $this->response($todos, REST_Controller::HTTP_OK);
        }

        $this->response([
            'status'  => FALSE,
            'message' => 'No todos found.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }

    /**
     * Parse a multipart/form-data body for PUT requests — PHP doesn't
     * populate $_POST for PUT multipart. Only extracts text fields.
     */
    private function _parse_multipart_body($body, $content_type)
    {
        if (!preg_match('/boundary="?([^";\s]+)"?/', $content_type, $bm)) {
            return [];
        }
        $boundary = $bm[1];
        $parts    = preg_split('/--' . preg_quote($boundary, '/') . '(--)?/', $body);

        array_shift($parts);
        array_pop($parts);

        $data = [];
        foreach ($parts as $part) {
            $part = ltrim($part, "\r\n");
            if (!preg_match('/name="([^"]+)"/', $part, $nm)) {
                continue;
            }
            if (preg_match('/filename="/', $part)) {
                continue;
            }
            $pieces = preg_split("/\r?\n\r?\n/", $part, 2);
            if (count($pieces) === 2) {
                $data[$nm[1]] = rtrim($pieces[1], "\r\n");
            }
        }
        return $data;
    }
}
