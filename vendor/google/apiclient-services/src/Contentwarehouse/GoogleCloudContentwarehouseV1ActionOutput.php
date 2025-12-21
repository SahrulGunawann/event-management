<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ActionOutput extends \Google\Model
{
  
  public const ACTION_STATE_UNKNOWN = 'UNKNOWN';
  
  public const ACTION_STATE_ACTION_SUCCEEDED = 'ACTION_SUCCEEDED';
  
  public const ACTION_STATE_ACTION_FAILED = 'ACTION_FAILED';
  
  public const ACTION_STATE_ACTION_TIMED_OUT = 'ACTION_TIMED_OUT';
  
  public const ACTION_STATE_ACTION_PENDING = 'ACTION_PENDING';
  
  public $actionId;
  
  public $actionState;
  
  public $outputMessage;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setActionState($actionState)
  {
    $this->actionState = $actionState;
  }
  
  public function getActionState()
  {
    return $this->actionState;
  }
  
  public function setOutputMessage($outputMessage)
  {
    $this->outputMessage = $outputMessage;
  }
  
  public function getOutputMessage()
  {
    return $this->outputMessage;
  }
}


class_alias(GoogleCloudContentwarehouseV1ActionOutput::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ActionOutput');
