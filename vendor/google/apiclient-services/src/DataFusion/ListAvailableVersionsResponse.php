<?php


namespace Google\Service\DataFusion;

class ListAvailableVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $availableVersionsType = Version::class;
  protected $availableVersionsDataType = 'array';
  
  public $nextPageToken;
  protected $versionsType = Version::class;
  protected $versionsDataType = 'array';

  
  public function setAvailableVersions($availableVersions)
  {
    $this->availableVersions = $availableVersions;
  }
  
  public function getAvailableVersions()
  {
    return $this->availableVersions;
  }
  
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


class_alias(ListAvailableVersionsResponse::class, 'Google_Service_DataFusion_ListAvailableVersionsResponse');
