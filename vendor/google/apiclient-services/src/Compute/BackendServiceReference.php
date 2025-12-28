<?php


namespace Google\Service\Compute;

class BackendServiceReference extends \Google\Model
{
  
  public $backendService;

  
  public function setBackendService($backendService)
  {
    $this->backendService = $backendService;
  }
  
  public function getBackendService()
  {
    return $this->backendService;
  }
}


class_alias(BackendServiceReference::class, 'Google_Service_Compute_BackendServiceReference');
