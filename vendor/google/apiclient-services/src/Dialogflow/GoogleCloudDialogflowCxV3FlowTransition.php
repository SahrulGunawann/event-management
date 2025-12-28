<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FlowTransition extends \Google\Model
{
  
  public $displayName;
  
  public $flow;

  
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
}


class_alias(GoogleCloudDialogflowCxV3FlowTransition::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FlowTransition');
