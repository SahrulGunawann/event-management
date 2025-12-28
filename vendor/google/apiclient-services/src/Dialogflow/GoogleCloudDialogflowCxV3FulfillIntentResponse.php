<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FulfillIntentResponse extends \Google\Model
{
  
  public $outputAudio;
  protected $outputAudioConfigType = GoogleCloudDialogflowCxV3OutputAudioConfig::class;
  protected $outputAudioConfigDataType = '';
  protected $queryResultType = GoogleCloudDialogflowCxV3QueryResult::class;
  protected $queryResultDataType = '';
  
  public $responseId;

  
  public function setOutputAudio($outputAudio)
  {
    $this->outputAudio = $outputAudio;
  }
  
  public function getOutputAudio()
  {
    return $this->outputAudio;
  }
  
  public function setOutputAudioConfig(GoogleCloudDialogflowCxV3OutputAudioConfig $outputAudioConfig)
  {
    $this->outputAudioConfig = $outputAudioConfig;
  }
  
  public function getOutputAudioConfig()
  {
    return $this->outputAudioConfig;
  }
  
  public function setQueryResult(GoogleCloudDialogflowCxV3QueryResult $queryResult)
  {
    $this->queryResult = $queryResult;
  }
  
  public function getQueryResult()
  {
    return $this->queryResult;
  }
  
  public function setResponseId($responseId)
  {
    $this->responseId = $responseId;
  }
  
  public function getResponseId()
  {
    return $this->responseId;
  }
}


class_alias(GoogleCloudDialogflowCxV3FulfillIntentResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FulfillIntentResponse');
