<?php


namespace Google\Service\CloudBuild;

class HTTPDelivery extends \Google\Model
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


class_alias(HTTPDelivery::class, 'Google_Service_CloudBuild_HTTPDelivery');
