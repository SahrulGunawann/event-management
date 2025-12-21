<?php


namespace Google\Service\ToolResults;

class IndividualOutcome extends \Google\Model
{
  
  public const OUTCOME_SUMMARY_unset = 'unset';
  
  public const OUTCOME_SUMMARY_success = 'success';
  
  public const OUTCOME_SUMMARY_failure = 'failure';
  
  public const OUTCOME_SUMMARY_inconclusive = 'inconclusive';
  
  public const OUTCOME_SUMMARY_skipped = 'skipped';
  
  public const OUTCOME_SUMMARY_flaky = 'flaky';
  
  public $multistepNumber;
  
  public $outcomeSummary;
  protected $runDurationType = Duration::class;
  protected $runDurationDataType = '';
  
  public $stepId;

  
  public function setMultistepNumber($multistepNumber)
  {
    $this->multistepNumber = $multistepNumber;
  }
  
  public function getMultistepNumber()
  {
    return $this->multistepNumber;
  }
  
  public function setOutcomeSummary($outcomeSummary)
  {
    $this->outcomeSummary = $outcomeSummary;
  }
  
  public function getOutcomeSummary()
  {
    return $this->outcomeSummary;
  }
  
  public function setRunDuration(Duration $runDuration)
  {
    $this->runDuration = $runDuration;
  }
  
  public function getRunDuration()
  {
    return $this->runDuration;
  }
  
  public function setStepId($stepId)
  {
    $this->stepId = $stepId;
  }
  
  public function getStepId()
  {
    return $this->stepId;
  }
}


class_alias(IndividualOutcome::class, 'Google_Service_ToolResults_IndividualOutcome');
