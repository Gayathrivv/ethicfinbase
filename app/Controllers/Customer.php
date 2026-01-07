<?php

namespace App\Controllers;

use App\Models\ethicb_model;

class Customer extends BaseController
{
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



    public function savecustomer()
    {
        try {
            // Forward all POST data to App A's API
            $response = $this->apiCall->post($this->apiBase . 'api/createcustomer', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => $result['message'] ?? 'Customer created successfully',
                    'data'    => $result['data'] ?? []
                ]);
            } else {
                // API returned failure
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $result['message'] ?? 'Customer creation failed',
                ]);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API call failed: ' . $e->getMessage(),
            ]);
        }
    }

    public function viewcustomer()
    {
        try {
            
            $response = $this->apiCall->post($this->apiBase . 'api/viewcustomer', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => $result['message'] ?? 'Customer data retrieved successfully',
                    'data'    => $result['data'] ?? []
                ]);
            } else {
                
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $result['message'] ?? 'Failed to retrieve customer data',
                ]);
            }
        } catch (\Exception $e) {
            // Return error as JSON
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API call failed: ' . $e->getMessage(),
            ]);
        }
    }

    public function editcustomer()
    {
        try {
            $response = $this->apiCall->post($this->apiBase . 'api/editcustomer', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => $result['message'] ?? 'Customer updated successfully',
                    'data'    => $result['data'] ?? []
                ]);
            } else {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $result['message'] ?? 'Customer update failed',
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API call failed: ' . $e->getMessage(),
            ]);
        }
    }

    public function deletecustomer()
    {
        try {
     
            $response = $this->apiCall->post($this->apiBase . 'api/deletecustomer', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => $result['message'] ?? 'Customer deleted successfully',
                    'data'    => $result['data'] ?? []
                ]);
            } else {
      
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $result['message'] ?? 'Customer deletion failed',
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'API call failed: ' . $e->getMessage(),
            ]);
        }
    }


}

    ?>