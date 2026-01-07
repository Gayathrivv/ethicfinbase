<?php

namespace App\Controllers;

use App\Models\ethicb_model;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestTrait;

class Project extends BaseController
{
    use ResponseTrait;
    protected $model;
    protected $db;
    protected $apiCall;
    protected $apiBase;
    public function __construct() 
    {
        $this->apiCall = \Config\Services::curlrequest();
        $config = new \Config\Api();
        $this->apiBase = $config->apiBaseURL;
    }

    public function send_response($rdata, $status = true, $message = "", $access = "0", $error = null)
    {
        $response['status'] = $status;
        $response['access'] = $access;
        $response['message'] = $message;
        $response['data'] = $rdata;
        $response['error'] = $error;
        return $this->respond($response);
    }
    public function createproject()
    {
        try {

            $response = $this->apiCall->get($this->apiBase . 'createproject', []);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'];
                return $this->send_response($result['data'], true, $result['message'] ?? 'Data fetched Successfully', 0, $error);
            } else {
                // API returned failure
                $error['code'] = '';
                $error['errormessage'] = $result['errorcode']['errormessage'];
                return $this->send_response([], false, $result['message'] ?? 'Error Fetching data ', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error loading page: ', 0, $error);
        }
    }
    public function saveproject()
    {
        try {
            // Forward all POST data to App A's API
            $response = $this->apiCall->post($this->apiBase . 'saveproject', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'];
                return $this->send_response($result['data'], true, $result['message'] ?? 'Project Saved Successfully', 0, $error);
            } else {
                // API returned failure
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'];
                return $this->send_response($result['data'], false, $result['message'] ?? 'Project saving failed', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error loading page: ', 0, $error);
        }
    }

    public function editproject()
    {
        try {
            // Forward all POST data to App A's API
            $id = $this->request->getGet('id');
            $response = $this->apiCall->get($this->apiBase . 'editproject?id=' . $id, []);
 
            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Data fetched Successfully', 0, $error);
            } else {
                // API returned failure
                $error['code'] = '';
                $error['errormessage'] =  $result['error']['errormessage'] ?? '';
                return $this->send_response([], false, 'Error Fetching data ', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully

            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();


            return $this->send_response([], false, 'Error loading page: ', 0, $error);
        }
    }
    public function saveeditedproject()
    {
        try {
            // Forward all POST data to App A's API
            $response = $this->apiCall->post($this->apiBase . 'saveeditedproject', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Data updated Successfully', 0, $error);
            } else {
                // API returned failure
                $error['code'] = '';
                $error['errormessage'] = 'Project Updation failed';
                return $this->send_response($result['data'], false, $result['message'] ?? 'Project Updation Failed', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error updating project ', 0, $error);
        }
    }
    public function projects()
    { 
        try {
            // Get GET parameters
            $page   = $this->request->getGet('page');
            $search = $this->request->getGet('search');

            // Set defaults if empty
            $page = !empty($page) ? (int)$page : 1;       // default to page 1
            $search = !empty($search) ? $search : '';     // default to empty string

            // Build URL with safe encoding
            $url = $this->apiBase . 'projects?page=' . $page;
            if ($search !== '') {
                $url .= '&search=' . urlencode($search);
            }

            // Call API
            $response = $this->apiCall->get($url, []);
            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response(
                    $result['data'],
                    true,
                    $result['message'] ?? 'Data updated Successfully',
                    0,
                    $error
                );
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error listing project', 0, $error);
        }
    }

    public function deleteproject()
    {
        try {

            $response = $this->apiCall->post($this->apiBase . 'deleteproject', [
                'form_params' => $this->request->getPost()
            ]);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'] ?? '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Project deleted Successfully', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error deleting project ', 0, $error);
        }
    }


    public function createworkers()
    {
        try {

            $response = $this->apiCall->get($this->apiBase . 'createworkers', []);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, 'Page loaded successfully', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error loading  page', 0, $error);
        }
    }

    public function savecreateworkers()
    {
        try {

            $response = $this->apiCall->post($this->apiBase . 'savecreateworkers', [
                'form_params' => $this->request->getpost()
            ]);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'workers saved successfully', 0, $error);
            } else {
                $error['code'] = '';
                $error['errormessage'] = 'error in saving workers';
                return $this->send_response($result['data'], true, $result['error']['errormessage'] ?? 'error  saving  workers successfully', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error saving workers', 0, $error);
        }
    }

    public function editcreateworkers()
    {
        try {
            $id = $this->request->getGet('id');
            $response = $this->apiCall->get($this->apiBase . 'editcreateworkers?id=' . $id, []);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'workers saved successfully', 0, $error);
            } else {
                $error['code'] = '';
                $error['errormessage'] = 'error in saving workers';
                return $this->send_response($result['data'], true, $result['error']['errormessage'] ?? 'error  saving  workers successfully', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error saving workers', 0, $error);
        }
    }
    public function saveeditcreateworkers()
    {
        try {
            $response = $this->apiCall->post($this->apiBase . 'saveeditcreateworkers', [
                'form_params' => $this->request->getPost()
            ]);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Workers updated successfully', 0, $error);
            } else {
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'] ?? 'Error updating workers';
                return $this->send_response($result['data'], false, $result['message'] ?? 'Workers update failed', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error updating workers', 0, $error);
        }
    }
    public function manpowersupply()
    {
        try {
            // You can add GET parameters if needed, e.g., $page, $search
            $page   = $this->request->getGet('page') ?? 1;
            $search = $this->request->getGet('search') ?? '';
            $search = trim($search, "\"' ");

            $url = $this->apiBase . 'manpowersupply?page=' . $page;
            if ($search !== '') {
                $url .= '&search=' . urlencode($search);
            }

            $response = $this->apiCall->get($url, []);
            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Manpower supply listed successfully', 0, $error);
            } else {
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'] ?? 'Error listing manpower supply';
                return $this->send_response([], false, $result['message'] ?? 'Error listing manpower supply', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error listing manpower supply', 0, $error);
        }
    }

    public function deleteprojectworkers()
    {
        try {
            $response = $this->apiCall->post($this->apiBase . 'deleteprojectworkers', [
                'form_params' => $this->request->getPost()
            ]);
            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Workers deleted successfully', 0, $error);
            } else {
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'] ?? 'Error deleting workers';
                return $this->send_response([], false, $result['message'] ?? 'Error deleting workers', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error deleting workers', 0, $error);
        }
    }
}
