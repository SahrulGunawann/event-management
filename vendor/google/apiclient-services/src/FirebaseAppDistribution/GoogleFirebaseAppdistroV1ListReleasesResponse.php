<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1ListReleasesResponse extends \Google\Collection
{
  protected $collection_key = 'releases';
  
  public $nextPageToken;
  protected $releasesType = GoogleFirebaseAppdistroV1Release::class;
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


class_alias(GoogleFirebaseAppdistroV1ListReleasesResponse::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1ListReleasesResponse');
