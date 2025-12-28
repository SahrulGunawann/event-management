<?php


namespace Google\Service\AppHub;

class ServiceReference extends \Google\Model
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


class_alias(ServiceReference::class, 'Google_Service_AppHub_ServiceReference');
