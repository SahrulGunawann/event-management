<?php


namespace Google\Service\WorkflowExecutions;

class StepEntryMetadata extends \Google\Model
{
  
  public const PROGRESS_TYPE_PROGRESS_TYPE_UNSPECIFIED = 'PROGRESS_TYPE_UNSPECIFIED';
  
  public const PROGRESS_TYPE_PROGRESS_TYPE_FOR = 'PROGRESS_TYPE_FOR';
  
  public const PROGRESS_TYPE_PROGRESS_TYPE_SWITCH = 'PROGRESS_TYPE_SWITCH';
  
  public const PROGRESS_TYPE_PROGRESS_TYPE_RETRY = 'PROGRESS_TYPE_RETRY';
  
  public const PROGRESS_TYPE_PROGRESS_TYPE_PARALLEL_FOR = 'PROGRESS_TYPE_PARALLEL_FOR';
  
  public const PROGRESS_TYPE_PROGRESS_TYPE_PARALLEL_BRANCH = 'PROGRESS_TYPE_PARALLEL_BRANCH';
  
  public $expectedIteration;
  
  public $progressNumber;
  
  public $progressType;
  
  public $threadId;

  
  public function setExpectedIteration($expectedIteration)
  {
    $this->expectedIteration = $expectedIteration;
  }
  
  public function getExpectedIteration()
  {
    return $this->expectedIteration;
  }
  
  public function setProgressNumber($progressNumber)
  {
    $this->progressNumber = $progressNumber;
  }
  
  public function getProgressNumber()
  {
    return $this->progressNumber;
  }
  
  public function setProgressType($progressType)
  {
    $this->progressType = $progressType;
  }
  
  public function getProgressType()
  {
    return $this->progressType;
  }
  
  public function setThreadId($threadId)
  {
    $this->threadId = $threadId;
  }
  
  public function getThreadId()
  {
    return $this->threadId;
  }
}


class_alias(StepEntryMetadata::class, 'Google_Service_WorkflowExecutions_StepEntryMetadata');
