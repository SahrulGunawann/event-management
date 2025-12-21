<?php


namespace Google\Service\Parallelstore;

class DestinationGcsBucket extends \Google\Model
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


class_alias(DestinationGcsBucket::class, 'Google_Service_Parallelstore_DestinationGcsBucket');
