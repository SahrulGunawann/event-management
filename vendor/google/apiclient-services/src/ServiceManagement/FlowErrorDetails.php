<?php


namespace Google\Service\ServiceManagement;

class FlowErrorDetails extends \Google\Model
{
  
  public $exceptionType;
  
  public $flowStepId;

  
  public function setExceptionType($exceptionType)
  {
    $this->exceptionType = $exceptionType;
  }
  
  public function getExceptionType()
  {
    return $this->exceptionType;
  }
  
  public function setFlowStepId($flowStepId)
  {
    $this->flowStepId = $flowStepId;
  }
  
  public function getFlowStepId()
  {
    return $this->flowStepId;
  }
}


class_alias(FlowErrorDetails::class, 'Google_Service_ServiceManagement_FlowErrorDetails');
