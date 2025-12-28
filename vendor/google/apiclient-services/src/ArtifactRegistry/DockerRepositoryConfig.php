<?php


namespace Google\Service\ArtifactRegistry;

class DockerRepositoryConfig extends \Google\Model
{
  
  public $immutableTags;

  
  public function setImmutableTags($immutableTags)
  {
    $this->immutableTags = $immutableTags;
  }
  
  public function getImmutableTags()
  {
    return $this->immutableTags;
  }
}


class_alias(DockerRepositoryConfig::class, 'Google_Service_ArtifactRegistry_DockerRepositoryConfig');
