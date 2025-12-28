<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2WebhookResponse extends \Google\Collection
{
  protected $collection_key = 'sessionEntityTypes';
  protected $followupEventInputType = GoogleCloudDialogflowV2EventInput::class;
  protected $followupEventInputDataType = '';
  protected $fulfillmentMessagesType = GoogleCloudDialogflowV2IntentMessage::class;
  protected $fulfillmentMessagesDataType = 'array';
  
  public $fulfillmentText;
  protected $outputContextsType = GoogleCloudDialogflowV2Context::class;
  protected $outputContextsDataType = 'array';
  
  public $payload;
  protected $sessionEntityTypesType = GoogleCloudDialogflowV2SessionEntityType::class;
  protected $sessionEntityTypesDataType = 'array';
  
  public $source;

  
  public function setFollowupEventInput(GoogleCloudDialogflowV2EventInput $followupEventInput)
  {
    $this->followupEventInput = $followupEventInput;
  }
  
  public function getFollowupEventInput()
  {
    return $this->followupEventInput;
  }
  
  public function setFulfillmentMessages($fulfillmentMessages)
  {
    $this->fulfillmentMessages = $fulfillmentMessages;
  }
  
  public function getFulfillmentMessages()
  {
    return $this->fulfillmentMessages;
  }
  
  public function setFulfillmentText($fulfillmentText)
  {
    $this->fulfillmentText = $fulfillmentText;
  }
  
  public function getFulfillmentText()
  {
    return $this->fulfillmentText;
  }
  
  public function setOutputContexts($outputContexts)
  {
    $this->outputContexts = $outputContexts;
  }
  
  public function getOutputContexts()
  {
    return $this->outputContexts;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setSessionEntityTypes($sessionEntityTypes)
  {
    $this->sessionEntityTypes = $sessionEntityTypes;
  }
  
  public function getSessionEntityTypes()
  {
    return $this->sessionEntityTypes;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(GoogleCloudDialogflowV2WebhookResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2WebhookResponse');
