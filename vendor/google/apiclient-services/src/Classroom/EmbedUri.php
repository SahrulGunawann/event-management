<?php


namespace Google\Service\Classroom;

class EmbedUri extends \Google\Model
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


class_alias(EmbedUri::class, 'Google_Service_Classroom_EmbedUri');
