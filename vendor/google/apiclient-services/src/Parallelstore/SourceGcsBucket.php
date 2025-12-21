<?php


namespace Google\Service\Parallelstore;

class SourceGcsBucket extends \Google\Model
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


class_alias(SourceGcsBucket::class, 'Google_Service_Parallelstore_SourceGcsBucket');
