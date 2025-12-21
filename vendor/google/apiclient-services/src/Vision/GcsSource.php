<?php


namespace Google\Service\Vision;

class GcsSource extends \Google\Model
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


class_alias(GcsSource::class, 'Google_Service_Vision_GcsSource');
