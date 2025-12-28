<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1WebhookResponse extends \Google\Collection
{
  protected $collection_key = 'sessionEntityTypes';
  
  public $endInteraction;
  protected $followupEventInputType = GoogleCloudDialogflowV2beta1EventInput::class;
  protected $followupEventInputDataType = '';
  protected $fulfillmentMessagesType = GoogleCloudDialogflowV2beta1IntentMessage::class;
  protected $fulfillmentMessagesDataType = 'array';
  
  public $fulfillmentText;
  
  public $liveAgentHandoff;
  protected $outputContextsType = GoogleCloudDialogflowV2beta1Context::class;
  protected $outputContextsDataType = 'array';
  
  public $payload;
  protected $sessionEntityTypesType = GoogleCloudDialogflowV2beta1SessionEntityType::class;
  protected $sessionEntityTypesDataType = 'array';
  
  public $source;

  
  public function setEndInteraction($endInteraction)
  {
    $this->endInteraction = $endInteraction;
  }
  
  public function getEndInteraction()
  {
    return $this->endInteraction;
  }
  
  public function setFollowupEventInput(GoogleCloudDialogflowV2beta1EventInput $followupEventInput)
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
  
  public function setLiveAgentHandoff($liveAgentHandoff)
  {
    $this->liveAgentHandoff = $liveAgentHandoff;
  }
  
  public function getLiveAgentHandoff()
  {
    return $this->liveAgentHandoff;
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


class_alias(GoogleCloudDialogflowV2beta1WebhookResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1WebhookResponse');
