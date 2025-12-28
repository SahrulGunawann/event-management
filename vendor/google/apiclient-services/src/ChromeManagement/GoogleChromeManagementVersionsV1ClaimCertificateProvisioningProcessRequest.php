<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ClaimCertificateProvisioningProcessRequest extends \Google\Model
{
  
  public $callerInstanceId;

  
  public function setCallerInstanceId($callerInstanceId)
  {
    $this->callerInstanceId = $callerInstanceId;
  }
  
  public function getCallerInstanceId()
  {
    return $this->callerInstanceId;
  }
}


class_alias(GoogleChromeManagementVersionsV1ClaimCertificateProvisioningProcessRequest::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ClaimCertificateProvisioningProcessRequest');
