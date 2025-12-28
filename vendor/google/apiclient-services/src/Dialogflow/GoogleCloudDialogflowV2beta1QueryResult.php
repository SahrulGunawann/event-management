<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1QueryResult extends \Google\Collection
{
  protected $collection_key = 'outputContexts';
  
  public $action;
  
  public $allRequiredParamsPresent;
  
  public $cancelsSlotFilling;
  
  public $diagnosticInfo;
  protected $fulfillmentMessagesType = GoogleCloudDialogflowV2beta1IntentMessage::class;
  protected $fulfillmentMessagesDataType = 'array';
  
  public $fulfillmentText;
  protected $intentType = GoogleCloudDialogflowV2beta1Intent::class;
  protected $intentDataType = '';
  
  public $intentDetectionConfidence;
  protected $knowledgeAnswersType = GoogleCloudDialogflowV2beta1KnowledgeAnswers::class;
  protected $knowledgeAnswersDataType = '';
  
  public $languageCode;
  protected $outputContextsType = GoogleCloudDialogflowV2beta1Context::class;
  protected $outputContextsDataType = 'array';
  
  public $parameters;
  
  public $queryText;
  protected $sentimentAnalysisResultType = GoogleCloudDialogflowV2beta1SentimentAnalysisResult::class;
  protected $sentimentAnalysisResultDataType = '';
  
  public $speechRecognitionConfidence;
  
  public $webhookPayload;
  
  public $webhookSource;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setAllRequiredParamsPresent($allRequiredParamsPresent)
  {
    $this->allRequiredParamsPresent = $allRequiredParamsPresent;
  }
  
  public function getAllRequiredParamsPresent()
  {
    return $this->allRequiredParamsPresent;
  }
  
  public function setCancelsSlotFilling($cancelsSlotFilling)
  {
    $this->cancelsSlotFilling = $cancelsSlotFilling;
  }
  
  public function getCancelsSlotFilling()
  {
    return $this->cancelsSlotFilling;
  }
  
  public function setDiagnosticInfo($diagnosticInfo)
  {
    $this->diagnosticInfo = $diagnosticInfo;
  }
  
  public function getDiagnosticInfo()
  {
    return $this->diagnosticInfo;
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
  
  public function setIntent(GoogleCloudDialogflowV2beta1Intent $intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setIntentDetectionConfidence($intentDetectionConfidence)
  {
    $this->intentDetectionConfidence = $intentDetectionConfidence;
  }
  
  public function getIntentDetectionConfidence()
  {
    return $this->intentDetectionConfidence;
  }
  
  public function setKnowledgeAnswers(GoogleCloudDialogflowV2beta1KnowledgeAnswers $knowledgeAnswers)
  {
    $this->knowledgeAnswers = $knowledgeAnswers;
  }
  
  public function getKnowledgeAnswers()
  {
    return $this->knowledgeAnswers;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setOutputContexts($outputContexts)
  {
    $this->outputContexts = $outputContexts;
  }
  
  public function getOutputContexts()
  {
    return $this->outputContexts;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setQueryText($queryText)
  {
    $this->queryText = $queryText;
  }
  
  public function getQueryText()
  {
    return $this->queryText;
  }
  
  public function setSentimentAnalysisResult(GoogleCloudDialogflowV2beta1SentimentAnalysisResult $sentimentAnalysisResult)
  {
    $this->sentimentAnalysisResult = $sentimentAnalysisResult;
  }
  
  public function getSentimentAnalysisResult()
  {
    return $this->sentimentAnalysisResult;
  }
  
  public function setSpeechRecognitionConfidence($speechRecognitionConfidence)
  {
    $this->speechRecognitionConfidence = $speechRecognitionConfidence;
  }
  
  public function getSpeechRecognitionConfidence()
  {
    return $this->speechRecognitionConfidence;
  }
  
  public function setWebhookPayload($webhookPayload)
  {
    $this->webhookPayload = $webhookPayload;
  }
  
  public function getWebhookPayload()
  {
    return $this->webhookPayload;
  }
  
  public function setWebhookSource($webhookSource)
  {
    $this->webhookSource = $webhookSource;
  }
  
  public function getWebhookSource()
  {
    return $this->webhookSource;
  }
}


class_alias(GoogleCloudDialogflowV2beta1QueryResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1QueryResult');
