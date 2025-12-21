<?php


namespace Google\Service\ArtifactRegistry;

class CommonRemoteRepository extends \Google\Model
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


class_alias(CommonRemoteRepository::class, 'Google_Service_ArtifactRegistry_CommonRemoteRepository');
