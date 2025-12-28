<?php


namespace Google\Service\GKEHub;

class WorkloadCertificateSpec extends \Google\Model
{
  
  public const CERTIFICATE_MANAGEMENT_CERTIFICATE_MANAGEMENT_UNSPECIFIED = 'CERTIFICATE_MANAGEMENT_UNSPECIFIED';
  
  public const CERTIFICATE_MANAGEMENT_DISABLED = 'DISABLED';
  
  public const CERTIFICATE_MANAGEMENT_ENABLED = 'ENABLED';
  
  public $certificateManagement;

  
  public function setCertificateManagement($certificateManagement)
  {
    $this->certificateManagement = $certificateManagement;
  }
  
  public function getCertificateManagement()
  {
    return $this->certificateManagement;
  }
}


class_alias(WorkloadCertificateSpec::class, 'Google_Service_GKEHub_WorkloadCertificateSpec');
