<?php


namespace Google\Service\NetworkManagement;

class AppEngineVersionEndpoint extends \Google\Model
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


class_alias(AppEngineVersionEndpoint::class, 'Google_Service_NetworkManagement_AppEngineVersionEndpoint');
