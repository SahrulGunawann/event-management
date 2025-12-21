<?php


namespace Google\Service\ToolResults;

class PrimaryStep extends \Google\Collection
{
  
  public const ROLL_UP_unset = 'unset';
  
  public const ROLL_UP_success = 'success';
  
  public const ROLL_UP_failure = 'failure';
  
  public const ROLL_UP_inconclusive = 'inconclusive';
  
  public const ROLL_UP_skipped = 'skipped';
  
  public const ROLL_UP_flaky = 'flaky';
  protected $collection_key = 'individualOutcome';
  protected $individualOutcomeType = IndividualOutcome::class;
  protected $individualOutcomeDataType = 'array';
  
  public $rollUp;

  
  public function setIndividualOutcome($individualOutcome)
  {
    $this->individualOutcome = $individualOutcome;
  }
  
  public function getIndividualOutcome()
  {
    return $this->individualOutcome;
  }
  
  public function setRollUp($rollUp)
  {
    $this->rollUp = $rollUp;
  }
  
  public function getRollUp()
  {
    return $this->rollUp;
  }
}


class_alias(PrimaryStep::class, 'Google_Service_ToolResults_PrimaryStep');
