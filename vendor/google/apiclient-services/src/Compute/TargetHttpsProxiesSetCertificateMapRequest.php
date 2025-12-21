<?php


namespace Google\Service\Compute;

class TargetHttpsProxiesSetCertificateMapRequest extends \Google\Model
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


class_alias(TargetHttpsProxiesSetCertificateMapRequest::class, 'Google_Service_Compute_TargetHttpsProxiesSetCertificateMapRequest');
