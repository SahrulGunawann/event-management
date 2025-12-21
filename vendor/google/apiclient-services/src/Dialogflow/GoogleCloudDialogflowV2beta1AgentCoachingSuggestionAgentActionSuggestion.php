<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AgentCoachingSuggestionAgentActionSuggestion extends \Google\Model
{
  
  public $agentAction;
  protected $duplicateCheckResultType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestionDuplicateCheckResult::class;
  protected $duplicateCheckResultDataType = '';
  protected $sourcesType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources::class;
  protected $sourcesDataType = '';

  
  public function setAgentAction($agentAction)
  {
    $this->agentAction = $agentAction;
  }
  
  public function getAgentAction()
  {
    return $this->agentAction;
  }
  
  public function setDuplicateCheckResult(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionDuplicateCheckResult $duplicateCheckResult)
  {
    $this->duplicateCheckResult = $duplicateCheckResult;
  }
  
  public function getDuplicateCheckResult()
  {
    return $this->duplicateCheckResult;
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


class_alias(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionAgentActionSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AgentCoachingSuggestionAgentActionSuggestion');
