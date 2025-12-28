<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1alpha1SignDataResponse extends \Google\Model
{
  protected $certificateProvisioningProcessType = GoogleChromeManagementVersionsV1alpha1CertificateProvisioningProcess::class;
  protected $certificateProvisioningProcessDataType = '';

  
  public function setCertificateProvisioningProcess(GoogleChromeManagementVersionsV1alpha1CertificateProvisioningProcess $certificateProvisioningProcess)
  {
    $this->certificateProvisioningProcess = $certificateProvisioningProcess;
  }
  
  public function getCertificateProvisioningProcess()
  {
    return $this->certificateProvisioningProcess;
  }
}


class_alias(GoogleChromeManagementVersionsV1alpha1SignDataResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1alpha1SignDataResponse');
