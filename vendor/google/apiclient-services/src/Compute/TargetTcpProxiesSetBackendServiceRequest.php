<?php


namespace Google\Service\Compute;

class TargetTcpProxiesSetBackendServiceRequest extends \Google\Model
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


class_alias(TargetTcpProxiesSetBackendServiceRequest::class, 'Google_Service_Compute_TargetTcpProxiesSetBackendServiceRequest');
