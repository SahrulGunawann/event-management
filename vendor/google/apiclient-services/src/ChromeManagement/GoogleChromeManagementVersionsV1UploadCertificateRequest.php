<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1UploadCertificateRequest extends \Google\Model
{
  
  public $certificatePem;

  
  public function setCertificatePem($certificatePem)
  {
    $this->certificatePem = $certificatePem;
  }
  
  public function getCertificatePem()
  {
    return $this->certificatePem;
  }
}


class_alias(GoogleChromeManagementVersionsV1UploadCertificateRequest::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1UploadCertificateRequest');
