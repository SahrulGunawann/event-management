<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1GeneratorSuggestion extends \Google\Collection
{
  protected $collection_key = 'toolCallInfo';
  protected $agentCoachingSuggestionType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestion::class;
  protected $agentCoachingSuggestionDataType = '';
  protected $freeFormSuggestionType = GoogleCloudDialogflowV2beta1FreeFormSuggestion::class;
  protected $freeFormSuggestionDataType = '';
  protected $summarySuggestionType = GoogleCloudDialogflowV2beta1SummarySuggestion::class;
  protected $summarySuggestionDataType = '';
  protected $toolCallInfoType = GoogleCloudDialogflowV2beta1GeneratorSuggestionToolCallInfo::class;
  protected $toolCallInfoDataType = 'array';

  
  public function setAgentCoachingSuggestion(GoogleCloudDialogflowV2beta1AgentCoachingSuggestion $agentCoachingSuggestion)
  {
    $this->agentCoachingSuggestion = $agentCoachingSuggestion;
  }
  
  public function getAgentCoachingSuggestion()
  {
    return $this->agentCoachingSuggestion;
  }
  
  public function setFreeFormSuggestion(GoogleCloudDialogflowV2beta1FreeFormSuggestion $freeFormSuggestion)
  {
    $this->freeFormSuggestion = $freeFormSuggestion;
  }
  
  public function getFreeFormSuggestion()
  {
    return $this->freeFormSuggestion;
  }
  
  public function setSummarySuggestion(GoogleCloudDialogflowV2beta1SummarySuggestion $summarySuggestion)
  {
    $this->summarySuggestion = $summarySuggestion;
  }
  
  public function getSummarySuggestion()
  {
    return $this->summarySuggestion;
  }
  
  public function setToolCallInfo($toolCallInfo)
  {
    $this->toolCallInfo = $toolCallInfo;
  }
  
  public function getToolCallInfo()
  {
    return $this->toolCallInfo;
  }
}


class_alias(GoogleCloudDialogflowV2beta1GeneratorSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1GeneratorSuggestion');
