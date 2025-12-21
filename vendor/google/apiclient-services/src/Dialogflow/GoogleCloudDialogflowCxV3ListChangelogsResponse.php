<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListChangelogsResponse extends \Google\Collection
{
  protected $collection_key = 'changelogs';
  protected $changelogsType = GoogleCloudDialogflowCxV3Changelog::class;
  protected $changelogsDataType = 'array';
  
  public $nextPageToken;

  
  public function setChangelogs($changelogs)
  {
    $this->changelogs = $changelogs;
  }
  
  public function getChangelogs()
  {
    return $this->changelogs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListChangelogsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListChangelogsResponse');
