<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSampleResponse extends \Google\Model
{
  protected $duplicateCheckResultType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestionDuplicateCheckResult::class;
  protected $duplicateCheckResultDataType = '';
  
  public $responseText;
  protected $sourcesType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources::class;
  protected $sourcesDataType = '';

  
  public function setDuplicateCheckResult(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionDuplicateCheckResult $duplicateCheckResult)
  {
    $this->duplicateCheckResult = $duplicateCheckResult;
  }
  
  public function getDuplicateCheckResult()
  {
    return $this->duplicateCheckResult;
  }
  
  public function setResponseText($responseText)
  {
    $this->responseText = $responseText;
  }
  
  public function getResponseText()
  {
    return $this->responseText;
  }
  
  public function setSources(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources $sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSampleResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSampleResponse');
