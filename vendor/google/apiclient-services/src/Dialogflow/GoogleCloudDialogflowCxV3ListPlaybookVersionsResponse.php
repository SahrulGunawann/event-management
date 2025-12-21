<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListPlaybookVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'playbookVersions';
  
  public $nextPageToken;
  protected $playbookVersionsType = GoogleCloudDialogflowCxV3PlaybookVersion::class;
  protected $playbookVersionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlaybookVersions($playbookVersions)
  {
    $this->playbookVersions = $playbookVersions;
  }
  
  public function getPlaybookVersions()
  {
    return $this->playbookVersions;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListPlaybookVersionsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListPlaybookVersionsResponse');
