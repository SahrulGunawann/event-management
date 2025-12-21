<?php


namespace Google\Service\Compute;

class TargetSslProxiesSetBackendServiceRequest extends \Google\Model
{
  
  public $service;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(TargetSslProxiesSetBackendServiceRequest::class, 'Google_Service_Compute_TargetSslProxiesSetBackendServiceRequest');
