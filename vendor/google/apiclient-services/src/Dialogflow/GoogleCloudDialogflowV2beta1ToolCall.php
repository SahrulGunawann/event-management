<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ToolCall extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_TRIGGERED = 'TRIGGERED';
  
  public const STATE_NEEDS_CONFIRMATION = 'NEEDS_CONFIRMATION';
  
  public $action;
  
  public $answerRecord;
  
  public $createTime;
  
  public $inputParameters;
  
  public $state;
  
  public $tool;
  
  public $toolDisplayDetails;
  
  public $toolDisplayName;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTool($tool)
  {
    $this->tool = $tool;
  }
  
  public function getTool()
  {
    return $this->tool;
  }
  
  public function setToolDisplayDetails($toolDisplayDetails)
  {
    $this->toolDisplayDetails = $toolDisplayDetails;
  }
  
  public function getToolDisplayDetails()
  {
    return $this->toolDisplayDetails;
  }
  
  public function setToolDisplayName($toolDisplayName)
  {
    $this->toolDisplayName = $toolDisplayName;
  }
  
  public function getToolDisplayName()
  {
    return $this->toolDisplayName;
  }
}


class_alias(GoogleCloudDialogflowV2beta1ToolCall::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ToolCall');
