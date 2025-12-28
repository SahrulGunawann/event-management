<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FlowInvocation extends \Google\Model
{
  
  public const FLOW_STATE_OUTPUT_STATE_UNSPECIFIED = 'OUTPUT_STATE_UNSPECIFIED';
  
  public const FLOW_STATE_OUTPUT_STATE_OK = 'OUTPUT_STATE_OK';
  
  public const FLOW_STATE_OUTPUT_STATE_CANCELLED = 'OUTPUT_STATE_CANCELLED';
  
  public const FLOW_STATE_OUTPUT_STATE_FAILED = 'OUTPUT_STATE_FAILED';
  
  public const FLOW_STATE_OUTPUT_STATE_ESCALATED = 'OUTPUT_STATE_ESCALATED';
  
  public const FLOW_STATE_OUTPUT_STATE_PENDING = 'OUTPUT_STATE_PENDING';
  
  public $displayName;
  
  public $flow;
  
  public $flowState;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFlow($flow)
  {
    $this->flow = $flow;
  }
  
  public function getFlow()
  {
    return $this->flow;
  }
  
  public function setFlowState($flowState)
  {
    $this->flowState = $flowState;
  }
  
  public function getFlowState()
  {
    return $this->flowState;
  }
}


class_alias(GoogleCloudDialogflowCxV3FlowInvocation::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FlowInvocation');
