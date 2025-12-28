<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'versions';
  
  public $nextPageToken;
  protected $versionsType = GoogleCloudDialogflowCxV3Version::class;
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


class_alias(GoogleCloudDialogflowCxV3ListVersionsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListVersionsResponse');
