<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolUse extends \Google\Model
{
  
  public $action;
  
  public $displayName;
  
  public $inputActionParameters;
  
  public $outputActionParameters;
  
  public $tool;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInputActionParameters($inputActionParameters)
  {
    $this->inputActionParameters = $inputActionParameters;
  }
  
  public function getInputActionParameters()
  {
    return $this->inputActionParameters;
  }
  
  public function setOutputActionParameters($outputActionParameters)
  {
    $this->outputActionParameters = $outputActionParameters;
  }
  
  public function getOutputActionParameters()
  {
    return $this->outputActionParameters;
  }
  
  public function setTool($tool)
  {
    $this->tool = $tool;
  }
  
  public function getTool()
  {
    return $this->tool;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolUse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolUse');
