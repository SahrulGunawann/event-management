<?php


namespace Google\Service\ToolResults;

class TestCase extends \Google\Collection
{
  
  public const STATUS_passed = 'passed';
  
  public const STATUS_failed = 'failed';
  
  public const STATUS_error = 'error';
  
  public const STATUS_skipped = 'skipped';
  
  public const STATUS_flaky = 'flaky';
  protected $collection_key = 'toolOutputs';
  protected $elapsedTimeType = Duration::class;
  protected $elapsedTimeDataType = '';
  protected $endTimeType = Timestamp::class;
  protected $endTimeDataType = '';
  
  public $skippedMessage;
  protected $stackTracesType = StackTrace::class;
  protected $stackTracesDataType = 'array';
  protected $startTimeType = Timestamp::class;
  protected $startTimeDataType = '';
  
  public $status;
  
  public $testCaseId;
  protected $testCaseReferenceType = TestCaseReference::class;
  protected $testCaseReferenceDataType = '';
  protected $toolOutputsType = ToolOutputReference::class;
  protected $toolOutputsDataType = 'array';

  
  public function setElapsedTime(Duration $elapsedTime)
  {
    $this->elapsedTime = $elapsedTime;
  }
  
  public function getElapsedTime()
  {
    return $this->elapsedTime;
  }
  
  public function setEndTime(Timestamp $endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setSkippedMessage($skippedMessage)
  {
    $this->skippedMessage = $skippedMessage;
  }
  
  public function getSkippedMessage()
  {
    return $this->skippedMessage;
  }
  
  public function setStackTraces($stackTraces)
  {
    $this->stackTraces = $stackTraces;
  }
  
  public function getStackTraces()
  {
    return $this->stackTraces;
  }
  
  public function setStartTime(Timestamp $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTestCaseId($testCaseId)
  {
    $this->testCaseId = $testCaseId;
  }
  
  public function getTestCaseId()
  {
    return $this->testCaseId;
  }
  
  public function setTestCaseReference(TestCaseReference $testCaseReference)
  {
    $this->testCaseReference = $testCaseReference;
  }
  
  public function getTestCaseReference()
  {
    return $this->testCaseReference;
  }
  
  public function setToolOutputs($toolOutputs)
  {
    $this->toolOutputs = $toolOutputs;
  }
  
  public function getToolOutputs()
  {
    return $this->toolOutputs;
  }
}


class_alias(TestCase::class, 'Google_Service_ToolResults_TestCase');
