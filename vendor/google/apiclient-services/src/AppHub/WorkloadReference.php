<?php


namespace Google\Service\AppHub;

class WorkloadReference extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(WorkloadReference::class, 'Google_Service_AppHub_WorkloadReference');
