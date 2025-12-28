<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DetectIntentResponse extends \Google\Model
{
  
  public const RESPONSE_TYPE_RESPONSE_TYPE_UNSPECIFIED = 'RESPONSE_TYPE_UNSPECIFIED';
  
  public const RESPONSE_TYPE_PARTIAL = 'PARTIAL';
  
  public const RESPONSE_TYPE_FINAL = 'FINAL';
  
  public $allowCancellation;
  
  public $outputAudio;
  protected $outputAudioConfigType = GoogleCloudDialogflowCxV3OutputAudioConfig::class;
  protected $outputAudioConfigDataType = '';
  protected $queryResultType = GoogleCloudDialogflowCxV3QueryResult::class;
  protected $queryResultDataType = '';
  
  public $responseId;
  
  public $responseType;

  
  public function setAllowCancellation($allowCancellation)
  {
    $this->allowCancellation = $allowCancellation;
  }
  
  public function getAllowCancellation()
  {
    return $this->allowCancellation;
  }
  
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
  
  public function setResponseType($responseType)
  {
    $this->responseType = $responseType;
  }
  
  public function getResponseType()
  {
    return $this->responseType;
  }
}


class_alias(GoogleCloudDialogflowCxV3DetectIntentResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DetectIntentResponse');
