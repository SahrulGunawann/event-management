<?php


namespace Google\Service\Compute;

class TargetSslProxiesSetCertificateMapRequest extends \Google\Model
{
  
  public $certificateMap;

  
  public function setCertificateMap($certificateMap)
  {
    $this->certificateMap = $certificateMap;
  }
  
  public function getCertificateMap()
  {
    return $this->certificateMap;
  }
}


class_alias(TargetSslProxiesSetCertificateMapRequest::class, 'Google_Service_Compute_TargetSslProxiesSetCertificateMapRequest');
