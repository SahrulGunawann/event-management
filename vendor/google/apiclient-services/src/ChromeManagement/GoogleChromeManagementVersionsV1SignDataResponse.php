<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1SignDataResponse extends \Google\Model
{
  protected $certificateProvisioningProcessType = GoogleChromeManagementVersionsV1CertificateProvisioningProcess::class;
  protected $certificateProvisioningProcessDataType = '';

  
  public function setCertificateProvisioningProcess(GoogleChromeManagementVersionsV1CertificateProvisioningProcess $certificateProvisioningProcess)
  {
    $this->certificateProvisioningProcess = $certificateProvisioningProcess;
  }
  
  public function getCertificateProvisioningProcess()
  {
    return $this->certificateProvisioningProcess;
  }
}


class_alias(GoogleChromeManagementVersionsV1SignDataResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1SignDataResponse');
