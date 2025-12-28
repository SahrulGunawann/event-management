<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3GenerativeSettingsKnowledgeConnectorSettings extends \Google\Model
{
  
  public $agent;
  
  public $agentIdentity;
  
  public $agentScope;
  
  public $business;
  
  public $businessDescription;
  
  public $disableDataStoreFallback;

  
  public function setAgent($agent)
  {
    $this->agent = $agent;
  }
  
  public function getAgent()
  {
    return $this->agent;
  }
  
  public function setAgentIdentity($agentIdentity)
  {
    $this->agentIdentity = $agentIdentity;
  }
  
  public function getAgentIdentity()
  {
    return $this->agentIdentity;
  }
  
  public function setAgentScope($agentScope)
  {
    $this->agentScope = $agentScope;
  }
  
  public function getAgentScope()
  {
    return $this->agentScope;
  }
  
  public function setBusiness($business)
  {
    $this->business = $business;
  }
  
  public function getBusiness()
  {
    return $this->business;
  }
  
  public function setBusinessDescription($businessDescription)
  {
    $this->businessDescription = $businessDescription;
  }
  
  public function getBusinessDescription()
  {
    return $this->businessDescription;
  }
  
  public function setDisableDataStoreFallback($disableDataStoreFallback)
  {
    $this->disableDataStoreFallback = $disableDataStoreFallback;
  }
  
  public function getDisableDataStoreFallback()
  {
    return $this->disableDataStoreFallback;
  }
}


class_alias(GoogleCloudDialogflowCxV3GenerativeSettingsKnowledgeConnectorSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3GenerativeSettingsKnowledgeConnectorSettings');
