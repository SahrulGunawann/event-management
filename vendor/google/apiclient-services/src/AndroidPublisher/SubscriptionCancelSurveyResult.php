<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionCancelSurveyResult extends \Google\Model
{
  
  public $cancelSurveyReason;
  
  public $userInputCancelReason;

  
  public function setCancelSurveyReason($cancelSurveyReason)
  {
    $this->cancelSurveyReason = $cancelSurveyReason;
  }
  
  public function getCancelSurveyReason()
  {
    return $this->cancelSurveyReason;
  }
  
  public function setUserInputCancelReason($userInputCancelReason)
  {
    $this->userInputCancelReason = $userInputCancelReason;
  }
  
  public function getUserInputCancelReason()
  {
    return $this->userInputCancelReason;
  }
}


class_alias(SubscriptionCancelSurveyResult::class, 'Google_Service_AndroidPublisher_SubscriptionCancelSurveyResult');
