<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Action extends \Google\Model
{
  protected $agentUtteranceType = GoogleCloudDialogflowCxV3AgentUtterance::class;
  protected $agentUtteranceDataType = '';
  protected $flowInvocationType = GoogleCloudDialogflowCxV3FlowInvocation::class;
  protected $flowInvocationDataType = '';
  protected $flowTransitionType = GoogleCloudDialogflowCxV3FlowTransition::class;
  protected $flowTransitionDataType = '';
  protected $playbookInvocationType = GoogleCloudDialogflowCxV3PlaybookInvocation::class;
  protected $playbookInvocationDataType = '';
  protected $playbookTransitionType = GoogleCloudDialogflowCxV3PlaybookTransition::class;
  protected $playbookTransitionDataType = '';
  protected $toolUseType = GoogleCloudDialogflowCxV3ToolUse::class;
  protected $toolUseDataType = '';
  protected $userUtteranceType = GoogleCloudDialogflowCxV3UserUtterance::class;
  protected $userUtteranceDataType = '';

  
  public function setAgentUtterance(GoogleCloudDialogflowCxV3AgentUtterance $agentUtterance)
  {
    $this->agentUtterance = $agentUtterance;
  }
  
  public function getAgentUtterance()
  {
    return $this->agentUtterance;
  }
  
  public function setFlowInvocation(GoogleCloudDialogflowCxV3FlowInvocation $flowInvocation)
  {
    $this->flowInvocation = $flowInvocation;
  }
  
  public function getFlowInvocation()
  {
    return $this->flowInvocation;
  }
  
  public function setFlowTransition(GoogleCloudDialogflowCxV3FlowTransition $flowTransition)
  {
    $this->flowTransition = $flowTransition;
  }
  
  public function getFlowTransition()
  {
    return $this->flowTransition;
  }
  
  public function setPlaybookInvocation(GoogleCloudDialogflowCxV3PlaybookInvocation $playbookInvocation)
  {
    $this->playbookInvocation = $playbookInvocation;
  }
  
  public function getPlaybookInvocation()
  {
    return $this->playbookInvocation;
  }
  
  public function setPlaybookTransition(GoogleCloudDialogflowCxV3PlaybookTransition $playbookTransition)
  {
    $this->playbookTransition = $playbookTransition;
  }
  
  public function getPlaybookTransition()
  {
    return $this->playbookTransition;
  }
  
  public function setToolUse(GoogleCloudDialogflowCxV3ToolUse $toolUse)
  {
    $this->toolUse = $toolUse;
  }
  
  public function getToolUse()
  {
    return $this->toolUse;
  }
  
  public function setUserUtterance(GoogleCloudDialogflowCxV3UserUtterance $userUtterance)
  {
    $this->userUtterance = $userUtterance;
  }
  
  public function getUserUtterance()
  {
    return $this->userUtterance;
  }
}


class_alias(GoogleCloudDialogflowCxV3Action::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Action');
