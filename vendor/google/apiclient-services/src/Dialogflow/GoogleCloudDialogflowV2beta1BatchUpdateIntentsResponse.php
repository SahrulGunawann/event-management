<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1BatchUpdateIntentsResponse extends \Google\Collection
{
  protected $collection_key = 'intents';
  protected $intentsType = GoogleCloudDialogflowV2beta1Intent::class;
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


class_alias(GoogleCloudDialogflowV2beta1BatchUpdateIntentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1BatchUpdateIntentsResponse');
