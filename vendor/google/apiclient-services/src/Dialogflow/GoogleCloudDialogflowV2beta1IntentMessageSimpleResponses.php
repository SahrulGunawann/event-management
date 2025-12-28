<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageSimpleResponses extends \Google\Collection
{
  protected $collection_key = 'simpleResponses';
  protected $simpleResponsesType = GoogleCloudDialogflowV2beta1IntentMessageSimpleResponse::class;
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


class_alias(GoogleCloudDialogflowV2beta1IntentMessageSimpleResponses::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageSimpleResponses');
