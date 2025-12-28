<?php


namespace Google\Service\CloudHealthcare;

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


class_alias(GcsSource::class, 'Google_Service_CloudHealthcare_GcsSource');
