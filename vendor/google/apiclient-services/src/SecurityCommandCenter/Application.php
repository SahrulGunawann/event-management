<?php


namespace Google\Service\SecurityCommandCenter;

class Application extends \Google\Model
{
  
  public $baseUri;
  
  public $fullUri;

  
  public function setBaseUri($baseUri)
  {
    $this->baseUri = $baseUri;
  }
  
  public function getBaseUri()
  {
    return $this->baseUri;
  }
  
  public function setFullUri($fullUri)
  {
    $this->fullUri = $fullUri;
  }
  
  public function getFullUri()
  {
    return $this->fullUri;
  }
}


class_alias(Application::class, 'Google_Service_SecurityCommandCenter_Application');
