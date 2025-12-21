<?php


namespace Google\Service\WorkflowExecutions;

class Error extends \Google\Model
{
  
  public $context;
  
  public $payload;
  protected $stackTraceType = StackTrace::class;
  protected $stackTraceDataType = '';

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setStackTrace(StackTrace $stackTrace)
  {
    $this->stackTrace = $stackTrace;
  }
  
  public function getStackTrace()
  {
    return $this->stackTrace;
  }
}


class_alias(Error::class, 'Google_Service_WorkflowExecutions_Error');
