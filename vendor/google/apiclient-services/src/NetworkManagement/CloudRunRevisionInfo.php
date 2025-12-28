<?php


namespace Google\Service\NetworkManagement;

class CloudRunRevisionInfo extends \Google\Model
{
  
  public $displayName;
  
  public $location;
  
  public $serviceUri;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setServiceUri($serviceUri)
  {
    $this->serviceUri = $serviceUri;
  }
  
  public function getServiceUri()
  {
    return $this->serviceUri;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(CloudRunRevisionInfo::class, 'Google_Service_NetworkManagement_CloudRunRevisionInfo');
