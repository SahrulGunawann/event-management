<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListToolVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'toolVersions';
  
  public $nextPageToken;
  protected $toolVersionsType = GoogleCloudDialogflowCxV3ToolVersion::class;
  protected $toolVersionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setToolVersions($toolVersions)
  {
    $this->toolVersions = $toolVersions;
  }
  
  public function getToolVersions()
  {
    return $this->toolVersions;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListToolVersionsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListToolVersionsResponse');
