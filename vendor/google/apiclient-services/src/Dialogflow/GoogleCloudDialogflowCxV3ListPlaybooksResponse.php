<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListPlaybooksResponse extends \Google\Collection
{
  protected $collection_key = 'playbooks';
  
  public $nextPageToken;
  protected $playbooksType = GoogleCloudDialogflowCxV3Playbook::class;
  protected $playbooksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlaybooks($playbooks)
  {
    $this->playbooks = $playbooks;
  }
  
  public function getPlaybooks()
  {
    return $this->playbooks;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListPlaybooksResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListPlaybooksResponse');
