<?php


namespace Google\Service\Dataflow;

class Stack extends \Google\Model
{
  
  public $stackContent;
  
  public $threadCount;
  
  public $threadName;
  
  public $threadState;
  
  public $timestamp;

  
  public function setStackContent($stackContent)
  {
    $this->stackContent = $stackContent;
  }
  
  public function getStackContent()
  {
    return $this->stackContent;
  }
  
  public function setThreadCount($threadCount)
  {
    $this->threadCount = $threadCount;
  }
  
  public function getThreadCount()
  {
    return $this->threadCount;
  }
  
  public function setThreadName($threadName)
  {
    $this->threadName = $threadName;
  }
  
  public function getThreadName()
  {
    return $this->threadName;
  }
  
  public function setThreadState($threadState)
  {
    $this->threadState = $threadState;
  }
  
  public function getThreadState()
  {
    return $this->threadState;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(Stack::class, 'Google_Service_Dataflow_Stack');
