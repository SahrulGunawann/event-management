<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListToolsResponse extends \Google\Collection
{
  protected $collection_key = 'tools';
  
  public $nextPageToken;
  protected $toolsType = GoogleCloudDialogflowCxV3Tool::class;
  protected $toolsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTools($tools)
  {
    $this->tools = $tools;
  }
  
  public function getTools()
  {
    return $this->tools;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListToolsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListToolsResponse');
