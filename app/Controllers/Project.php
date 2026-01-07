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
    

    public function editprojectvehicles()
    {
        try {
            // Forward all POST data to App A's API
            $id = $this->request->getGet('id');
            $response = $this->apiCall->get($this->apiBase . 'editprojectvehicles?id=' . $id, []);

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
    public function saveeditedprojectvehicles()
    {
        try {
            // Forward all POST data to App A's API
            $response = $this->apiCall->post($this->apiBase . 'saveeditedprojectvehicles', [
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
                $error['errormessage'] = 'Project vehicles Updation failed';
                return $this->send_response($result['data'], false, $result['message'] ?? 'Project vehicles Updation Failed', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error updating project ', 0, $error);
        }
    }

    public function deleteprojectvehicles()
    {
        try {

            $response = $this->apiCall->post($this->apiBase . 'deleteprojectvehicles', [
                'form_params' => $this->request->getPost()
            ]);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'] ?? '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Project vehicles deleted Successfully', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error deleting project vehicles ', 0, $error);
        }
    }

        public function deletevehicle()
    {
        try {

            $response = $this->apiCall->post($this->apiBase . 'deletevehicle', [
                'form_params' => $this->request->getPost()
            ]);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'] ?? '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'vehicle deleted Successfully', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error deleting vehicle', 0, $error);
        }
    }


      public function releasevehicle()
    {
        try {
            // Forward all POST data to App A's API
            $response = $this->apiCall->post($this->apiBase . 'releasevehicle', [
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
                $error['errormessage'] = 'Release vehicles Updation failed';
                return $this->send_response($result['data'], false, $result['message'] ?? 'Release vehicles Updation Failed', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error Releasing vehicles ', 0, $error);
        }
    }

    
      public function reassignvehicle()
    {
        try {
            // Forward all POST data to App A's API
            $response = $this->apiCall->post($this->apiBase . 'reassignvehicle', [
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
                $error['errormessage'] = 'Release vehicles Updation failed';
                return $this->send_response($result['data'], false, $result['message'] ?? 'Reassign vehicle Failed', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error Reassign vehicle ', 0, $error);
        }
    }
   
}
