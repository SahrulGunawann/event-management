<?php


namespace Google\Service\WorkflowExecutions;

class Callback extends \Google\Collection
{
  protected $collection_key = 'availablePayloads';
  
  public $availablePayloads;
  
  public $method;
  
  public $name;
  
  public $waiters;

  
  public function setAvailablePayloads($availablePayloads)
  {
    $this->availablePayloads = $availablePayloads;
  }
  
  public function getAvailablePayloads()
  {
    return $this->availablePayloads;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWaiters($waiters)
  {
    $this->waiters = $waiters;
  }
  
  public function getWaiters()
  {
    return $this->waiters;
  }
}


class_alias(Callback::class, 'Google_Service_WorkflowExecutions_Callback');
