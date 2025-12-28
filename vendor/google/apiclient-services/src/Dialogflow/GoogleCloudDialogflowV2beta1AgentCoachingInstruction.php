<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AgentCoachingInstruction extends \Google\Model
{
  
  public $agentAction;
  
  public $condition;
  
  public $displayDetails;
  
  public $displayName;
  protected $duplicateCheckResultType = GoogleCloudDialogflowV2beta1AgentCoachingInstructionDuplicateCheckResult::class;
  protected $duplicateCheckResultDataType = '';
  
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
  
  public function setDisplayDetails($displayDetails)
  {
    $this->displayDetails = $displayDetails;
  }
  
  public function getDisplayDetails()
  {
    return $this->displayDetails;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDuplicateCheckResult(GoogleCloudDialogflowV2beta1AgentCoachingInstructionDuplicateCheckResult $duplicateCheckResult)
  {
    $this->duplicateCheckResult = $duplicateCheckResult;
  }
  
  public function getDuplicateCheckResult()
  {
    return $this->duplicateCheckResult;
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


class_alias(GoogleCloudDialogflowV2beta1AgentCoachingInstruction::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AgentCoachingInstruction');
