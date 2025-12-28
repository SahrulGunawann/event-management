<?php


namespace Google\Service\WorkflowExecutions;

class Exception extends \Google\Model
{
  
  public $payload;

  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(Exception::class, 'Google_Service_WorkflowExecutions_Exception');
