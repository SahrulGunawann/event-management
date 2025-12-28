<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'versions';
  
  public $nextPageToken;
  protected $versionsType = GoogleCloudApihubV1Version::class;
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


class_alias(GoogleCloudApihubV1ListVersionsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListVersionsResponse');
