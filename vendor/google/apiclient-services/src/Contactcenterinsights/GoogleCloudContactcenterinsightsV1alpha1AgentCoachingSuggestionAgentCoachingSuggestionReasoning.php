<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentCoachingSuggestionReasoning extends \Google\Model
{
  
  public $agentActionTaken;
  
  public $issueSummary;

  
  public function setAgentActionTaken($agentActionTaken)
  {
    $this->agentActionTaken = $agentActionTaken;
  }
  
  public function getAgentActionTaken()
  {
    return $this->agentActionTaken;
  }
  
  public function setIssueSummary($issueSummary)
  {
    $this->issueSummary = $issueSummary;
  }
  
  public function getIssueSummary()
  {
    return $this->issueSummary;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentCoachingSuggestionReasoning::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentCoachingSuggestionReasoning');
