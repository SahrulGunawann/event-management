<?php


namespace Google\Service\ToolResults;

class MergedResult extends \Google\Collection
{
  
  public const STATE_unknownState = 'unknownState';
  
  public const STATE_pending = 'pending';
  
  public const STATE_inProgress = 'inProgress';
  
  public const STATE_complete = 'complete';
  protected $collection_key = 'testSuiteOverviews';
  protected $outcomeType = Outcome::class;
  protected $outcomeDataType = '';
  
  public $state;
  protected $testSuiteOverviewsType = TestSuiteOverview::class;
  protected $testSuiteOverviewsDataType = 'array';

  
  public function setOutcome(Outcome $outcome)
  {
    $this->outcome = $outcome;
  }
  
  public function getOutcome()
  {
    return $this->outcome;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTestSuiteOverviews($testSuiteOverviews)
  {
    $this->testSuiteOverviews = $testSuiteOverviews;
  }
  
  public function getTestSuiteOverviews()
  {
    return $this->testSuiteOverviews;
  }
}


class_alias(MergedResult::class, 'Google_Service_ToolResults_MergedResult');
