<?php


namespace Google\Service\ToolResults;

class TestExecutionStep extends \Google\Collection
{
  protected $collection_key = 'testSuiteOverviews';
  protected $testIssuesType = TestIssue::class;
  protected $testIssuesDataType = 'array';
  protected $testSuiteOverviewsType = TestSuiteOverview::class;
  protected $testSuiteOverviewsDataType = 'array';
  protected $testTimingType = TestTiming::class;
  protected $testTimingDataType = '';
  protected $toolExecutionType = ToolExecution::class;
  protected $toolExecutionDataType = '';

  
  public function setTestIssues($testIssues)
  {
    $this->testIssues = $testIssues;
  }
  
  public function getTestIssues()
  {
    return $this->testIssues;
  }
  
  public function setTestSuiteOverviews($testSuiteOverviews)
  {
    $this->testSuiteOverviews = $testSuiteOverviews;
  }
  
  public function getTestSuiteOverviews()
  {
    return $this->testSuiteOverviews;
  }
  
  public function setTestTiming(TestTiming $testTiming)
  {
    $this->testTiming = $testTiming;
  }
  
  public function getTestTiming()
  {
    return $this->testTiming;
  }
  
  public function setToolExecution(ToolExecution $toolExecution)
  {
    $this->toolExecution = $toolExecution;
  }
  
  public function getToolExecution()
  {
    return $this->toolExecution;
  }
}


class_alias(TestExecutionStep::class, 'Google_Service_ToolResults_TestExecutionStep');
