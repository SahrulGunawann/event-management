<?php


namespace Google\Service\CloudAlloyDBAdmin;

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


class_alias(GcsDestination::class, 'Google_Service_CloudAlloyDBAdmin_GcsDestination');
