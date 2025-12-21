<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1AgentCoachingInstruction extends \Google\Model
{
  
  public $agentAction;
  
  public $condition;
  
  public $description;
  
  public $displayName;
  
  public $metadata;
  
  public $systemAction;

  
  public function setAgentAction($agentAction)
  {
    $this->agentAction = $agentAction;
  }
  
  public function getAgentAction()
  {
    return $this->agentAction;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSystemAction($systemAction)
  {
    $this->systemAction = $systemAction;
  }
  
  public function getSystemAction()
  {
    return $this->systemAction;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1AgentCoachingInstruction::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1AgentCoachingInstruction');
