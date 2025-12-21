<?php


namespace Google\Service\SecurityCommandCenter;

class Reference extends \Google\Model
{
  
  public $source;
  
  public $uri;

  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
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


class_alias(Reference::class, 'Google_Service_SecurityCommandCenter_Reference');
