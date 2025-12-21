<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ConversationTurnUserInput extends \Google\Model
{
  
  public $enableSentimentAnalysis;
  
  public $injectedParameters;
  protected $inputType = GoogleCloudDialogflowCxV3beta1QueryInput::class;
  protected $inputDataType = '';
  
  public $isWebhookEnabled;

  
  public function setEnableSentimentAnalysis($enableSentimentAnalysis)
  {
    $this->enableSentimentAnalysis = $enableSentimentAnalysis;
  }
  
  public function getEnableSentimentAnalysis()
  {
    return $this->enableSentimentAnalysis;
  }
  
  public function setInjectedParameters($injectedParameters)
  {
    $this->injectedParameters = $injectedParameters;
  }
  
  public function getInjectedParameters()
  {
    return $this->injectedParameters;
  }
  
  public function setInput(GoogleCloudDialogflowCxV3beta1QueryInput $input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setIsWebhookEnabled($isWebhookEnabled)
  {
    $this->isWebhookEnabled = $isWebhookEnabled;
  }
  
  public function getIsWebhookEnabled()
  {
    return $this->isWebhookEnabled;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ConversationTurnUserInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ConversationTurnUserInput');
