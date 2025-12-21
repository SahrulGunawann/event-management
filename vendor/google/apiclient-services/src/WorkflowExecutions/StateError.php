<?php


namespace Google\Service\WorkflowExecutions;

class StateError extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_KMS_ERROR = 'KMS_ERROR';
  
  public $details;
  
  public $type;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(StateError::class, 'Google_Service_WorkflowExecutions_StateError');
