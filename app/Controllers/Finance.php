<?php

namespace App\Controllers;

use App\Models\ethicb_model;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestTrait;

class Finance extends BaseController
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
    

    public function createledger()
    {
        try {

            $response = $this->apiCall->get($this->apiBase . 'createledger', []);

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
    public function saveledger()
    {
        try {
            // Forward all POST data to App A's API
            $response = $this->apiCall->post($this->apiBase . 'saveledger', [
                'form_params' => $this->request->getPost()
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'];
                return $this->send_response($result['data'], true, $result['message'] ?? 'Ledger Saved Successfully', 0, $error);
            } else {
                // API returned failure
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'];
                return $this->send_response($result['data'], false, $result['message'] ?? 'Ledger saving failed', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error loading page: ', 0, $error);
        }
    }

    public function deleteledgers()
    {
        try {

            $response = $this->apiCall->post($this->apiBase . 'deleteledgers', [
                'form_params' => $this->request->getPost()
            ]);
            $result = json_decode($response->getBody(), true);
            if (!empty($result['status']) && $result['status'] === true) {
                // API returned success
                $error['code'] = '';
                $error['errormessage'] = $result['error']['errormessage'] ?? '';
                return $this->send_response($result['data'], true, $result['message'] ?? 'Ledger deleted Successfully', 0, $error);
            }
        } catch (\Exception $e) {
            // Handle errors gracefully
            $error['code'] = '';
            $error['errormessage'] = $e->getMessage();
            return $this->send_response([], false, 'Error deleting Ledgers ', 0, $error);
        }
    }

     public function branchprofile()
    { 
        try {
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
                    $result['message'] ?? 'Data fetched Successfully',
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
}
