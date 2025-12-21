<?php


namespace Google\Service\ArtifactRegistry;

class ListVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'versions';
  
  public $nextPageToken;
  protected $versionsType = Version::class;
  protected $versionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(ListVersionsResponse::class, 'Google_Service_ArtifactRegistry_ListVersionsResponse');
