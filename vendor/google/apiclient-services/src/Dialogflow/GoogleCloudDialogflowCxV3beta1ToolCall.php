<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ToolCall extends \Google\Model
{
  
  public $action;
  
  public $inputParameters;
  
  public $tool;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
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


class_alias(GoogleCloudDialogflowCxV3beta1ToolCall::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ToolCall');
