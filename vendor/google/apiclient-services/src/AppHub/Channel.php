<?php


namespace Google\Service\AppHub;

class Channel extends \Google\Model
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


class_alias(Channel::class, 'Google_Service_AppHub_Channel');
