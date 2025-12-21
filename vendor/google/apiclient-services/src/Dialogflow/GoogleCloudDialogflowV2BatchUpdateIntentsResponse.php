<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2BatchUpdateIntentsResponse extends \Google\Collection
{
  protected $collection_key = 'intents';
  protected $intentsType = GoogleCloudDialogflowV2Intent::class;
  protected $intentsDataType = 'array';

  
  public function setIntents($intents)
  {
    $this->intents = $intents;
  }
  
  public function getIntents()
  {
    return $this->intents;
  }
}


class_alias(GoogleCloudDialogflowV2BatchUpdateIntentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2BatchUpdateIntentsResponse');
