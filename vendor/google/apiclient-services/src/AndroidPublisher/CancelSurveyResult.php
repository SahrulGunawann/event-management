<?php


namespace Google\Service\AndroidPublisher;

class CancelSurveyResult extends \Google\Model
{
  
  public const REASON_CANCEL_SURVEY_REASON_UNSPECIFIED = 'CANCEL_SURVEY_REASON_UNSPECIFIED';
  
  public const REASON_CANCEL_SURVEY_REASON_NOT_ENOUGH_USAGE = 'CANCEL_SURVEY_REASON_NOT_ENOUGH_USAGE';
  
  public const REASON_CANCEL_SURVEY_REASON_TECHNICAL_ISSUES = 'CANCEL_SURVEY_REASON_TECHNICAL_ISSUES';
  
  public const REASON_CANCEL_SURVEY_REASON_COST_RELATED = 'CANCEL_SURVEY_REASON_COST_RELATED';
  
  public const REASON_CANCEL_SURVEY_REASON_FOUND_BETTER_APP = 'CANCEL_SURVEY_REASON_FOUND_BETTER_APP';
  
  public const REASON_CANCEL_SURVEY_REASON_OTHERS = 'CANCEL_SURVEY_REASON_OTHERS';
  
  public $reason;
  
  public $reasonUserInput;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setReasonUserInput($reasonUserInput)
  {
    $this->reasonUserInput = $reasonUserInput;
  }
  
  public function getReasonUserInput()
  {
    return $this->reasonUserInput;
  }
}


class_alias(CancelSurveyResult::class, 'Google_Service_AndroidPublisher_CancelSurveyResult');
