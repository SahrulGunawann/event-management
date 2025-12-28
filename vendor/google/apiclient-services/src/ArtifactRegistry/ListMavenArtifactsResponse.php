<?php


namespace Google\Service\ArtifactRegistry;

class ListMavenArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'mavenArtifacts';
  protected $mavenArtifactsType = MavenArtifact::class;
  protected $mavenArtifactsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMavenArtifacts($mavenArtifacts)
  {
    $this->mavenArtifacts = $mavenArtifacts;
  }
  
  public function getMavenArtifacts()
  {
    return $this->mavenArtifacts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListMavenArtifactsResponse::class, 'Google_Service_ArtifactRegistry_ListMavenArtifactsResponse');
