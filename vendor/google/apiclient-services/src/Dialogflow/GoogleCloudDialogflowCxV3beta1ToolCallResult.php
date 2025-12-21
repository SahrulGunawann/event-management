<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ToolCallResult extends \Google\Model
{
  
  public $action;
  protected $errorType = GoogleCloudDialogflowCxV3beta1ToolCallResultError::class;
  protected $errorDataType = '';
  
  public $outputParameters;
  
  public $tool;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setError(GoogleCloudDialogflowCxV3beta1ToolCallResultError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setOutputParameters($outputParameters)
  {
    $this->outputParameters = $outputParameters;
  }
  
  public function getOutputParameters()
  {
    return $this->outputParameters;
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


class_alias(GoogleCloudDialogflowCxV3beta1ToolCallResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ToolCallResult');
