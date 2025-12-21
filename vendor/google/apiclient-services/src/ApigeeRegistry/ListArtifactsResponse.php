<?php


namespace Google\Service\ApigeeRegistry;

class ListArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'artifacts';
  protected $artifactsType = Artifact::class;
  protected $artifactsDataType = 'array';
  
  public $nextPageToken;

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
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


class_alias(ListArtifactsResponse::class, 'Google_Service_ApigeeRegistry_ListArtifactsResponse');
