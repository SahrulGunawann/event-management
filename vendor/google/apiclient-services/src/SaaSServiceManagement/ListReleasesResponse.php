<?php


namespace Google\Service\SaaSServiceManagement;

class ListReleasesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $releasesType = Release::class;
  protected $releasesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReleases($releases)
  {
    $this->releases = $releases;
  }
  
  public function getReleases()
  {
    return $this->releases;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListReleasesResponse::class, 'Google_Service_SaaSServiceManagement_ListReleasesResponse');
