<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ListVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'versions';
  
  public $nextPageToken;
  protected $versionsType = GoogleCloudMlV1Version::class;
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


class_alias(GoogleCloudMlV1ListVersionsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ListVersionsResponse');
