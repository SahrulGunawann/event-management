<?php


namespace Google\Service\ChromeManagement\Resource;

use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1CertificateProvisioningProcess;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1ClaimCertificateProvisioningProcessRequest;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1ClaimCertificateProvisioningProcessResponse;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1SetFailureRequest;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1SetFailureResponse;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1SignDataRequest;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1UploadCertificateRequest;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1UploadCertificateResponse;
use Google\Service\ChromeManagement\GoogleLongrunningOperation;


class CustomersCertificateProvisioningProcesses extends \Google\Service\Resource
{
  
  public function claim($name, GoogleChromeManagementVersionsV1ClaimCertificateProvisioningProcessRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('claim', [$params], GoogleChromeManagementVersionsV1ClaimCertificateProvisioningProcessResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleChromeManagementVersionsV1CertificateProvisioningProcess::class);
  }
  
  public function setFailure($name, GoogleChromeManagementVersionsV1SetFailureRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setFailure', [$params], GoogleChromeManagementVersionsV1SetFailureResponse::class);
  }
  
  public function signData($name, GoogleChromeManagementVersionsV1SignDataRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('signData', [$params], GoogleLongrunningOperation::class);
  }
  
  public function uploadCertificate($name, GoogleChromeManagementVersionsV1UploadCertificateRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('uploadCertificate', [$params], GoogleChromeManagementVersionsV1UploadCertificateResponse::class);
  }
}


class_alias(CustomersCertificateProvisioningProcesses::class, 'Google_Service_ChromeManagement_Resource_CustomersCertificateProvisioningProcesses');
