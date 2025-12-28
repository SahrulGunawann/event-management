<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageSimpleResponses extends \Google\Collection
{
  protected $collection_key = 'simpleResponses';
  protected $simpleResponsesType = GoogleCloudDialogflowV2IntentMessageSimpleResponse::class;
  protected $simpleResponsesDataType = 'array';

  
  public function setSimpleResponses($simpleResponses)
  {
    $this->simpleResponses = $simpleResponses;
  }
  
  public function getSimpleResponses()
  {
    return $this->simpleResponses;
  }
}


class_alias(GoogleCloudDialogflowV2IntentMessageSimpleResponses::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageSimpleResponses');
