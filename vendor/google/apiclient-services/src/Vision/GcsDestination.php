<?php


namespace Google\Service\Vision;

class GcsDestination extends \Google\Model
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


class_alias(GcsDestination::class, 'Google_Service_Vision_GcsDestination');
