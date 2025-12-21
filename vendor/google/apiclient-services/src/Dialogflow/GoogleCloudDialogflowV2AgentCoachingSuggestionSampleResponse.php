<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2AgentCoachingSuggestionSampleResponse extends \Google\Model
{
  protected $duplicateCheckResultType = GoogleCloudDialogflowV2AgentCoachingSuggestionDuplicateCheckResult::class;
  protected $duplicateCheckResultDataType = '';
  
  public $responseText;
  protected $sourcesType = GoogleCloudDialogflowV2AgentCoachingSuggestionSources::class;
  protected $sourcesDataType = '';

  
  public function setDuplicateCheckResult(GoogleCloudDialogflowV2AgentCoachingSuggestionDuplicateCheckResult $duplicateCheckResult)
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
  
  public function setSources(GoogleCloudDialogflowV2AgentCoachingSuggestionSources $sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(GoogleCloudDialogflowV2AgentCoachingSuggestionSampleResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2AgentCoachingSuggestionSampleResponse');
