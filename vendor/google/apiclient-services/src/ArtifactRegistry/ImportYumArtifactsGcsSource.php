<?php


namespace Google\Service\ArtifactRegistry;

class ImportYumArtifactsGcsSource extends \Google\Collection
{
  protected $collection_key = 'uris';
  
  public $uris;
  
  public $useWildcards;

  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
  
  public function setUseWildcards($useWildcards)
  {
    $this->useWildcards = $useWildcards;
  }
  
  public function getUseWildcards()
  {
    return $this->useWildcards;
  }
}


class_alias(ImportYumArtifactsGcsSource::class, 'Google_Service_ArtifactRegistry_ImportYumArtifactsGcsSource');
