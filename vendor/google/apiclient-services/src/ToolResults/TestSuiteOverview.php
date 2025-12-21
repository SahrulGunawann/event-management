<?php


namespace Google\Service\ToolResults;

class TestSuiteOverview extends \Google\Model
{
  protected $elapsedTimeType = Duration::class;
  protected $elapsedTimeDataType = '';
  
  public $errorCount;
  
  public $failureCount;
  
  public $flakyCount;
  
  public $name;
  
  public $skippedCount;
  
  public $totalCount;
  protected $xmlSourceType = FileReference::class;
  protected $xmlSourceDataType = '';

  
  public function setElapsedTime(Duration $elapsedTime)
  {
    $this->elapsedTime = $elapsedTime;
  }
  
  public function getElapsedTime()
  {
    return $this->elapsedTime;
  }
  
  public function setErrorCount($errorCount)
  {
    $this->errorCount = $errorCount;
  }
  
  public function getErrorCount()
  {
    return $this->errorCount;
  }
  
  public function setFailureCount($failureCount)
  {
    $this->failureCount = $failureCount;
  }
  
  public function getFailureCount()
  {
    return $this->failureCount;
  }
  
  public function setFlakyCount($flakyCount)
  {
    $this->flakyCount = $flakyCount;
  }
  
  public function getFlakyCount()
  {
    return $this->flakyCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSkippedCount($skippedCount)
  {
    $this->skippedCount = $skippedCount;
  }
  
  public function getSkippedCount()
  {
    return $this->skippedCount;
  }
  
  public function setTotalCount($totalCount)
  {
    $this->totalCount = $totalCount;
  }
  
  public function getTotalCount()
  {
    return $this->totalCount;
  }
  
  public function setXmlSource(FileReference $xmlSource)
  {
    $this->xmlSource = $xmlSource;
  }
  
  public function getXmlSource()
  {
    return $this->xmlSource;
  }
}


class_alias(TestSuiteOverview::class, 'Google_Service_ToolResults_TestSuiteOverview');
