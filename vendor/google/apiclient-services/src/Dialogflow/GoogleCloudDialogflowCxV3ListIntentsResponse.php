<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListIntentsResponse extends \Google\Collection
{
  protected $collection_key = 'intents';
  protected $intentsType = GoogleCloudDialogflowCxV3Intent::class;
  protected $intentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIntents($intents)
  {
    $this->intents = $intents;
  }
  
  public function getIntents()
  {
    return $this->intents;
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


class_alias(GoogleCloudDialogflowCxV3ListIntentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListIntentsResponse');
