<?php


namespace Google\Service\NetworkManagement;

class CloudRunRevisionEndpoint extends \Google\Model
{
  
  public $serviceUri;
  
  public $uri;

  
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


class_alias(CloudRunRevisionEndpoint::class, 'Google_Service_NetworkManagement_CloudRunRevisionEndpoint');
