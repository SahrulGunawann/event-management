<?php


namespace Google\Service\VersionHistory;

class ListReleasesResponse extends \Google\Collection
{
  protected $collection_key = 'releases';
  
  public $nextPageToken;
  protected $releasesType = Release::class;
  protected $releasesDataType = 'array';

  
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
}


class_alias(ListReleasesResponse::class, 'Google_Service_VersionHistory_ListReleasesResponse');
