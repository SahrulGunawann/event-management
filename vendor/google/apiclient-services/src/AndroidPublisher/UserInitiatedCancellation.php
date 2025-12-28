<?php


namespace Google\Service\AndroidPublisher;

class UserInitiatedCancellation extends \Google\Model
{
  protected $cancelSurveyResultType = CancelSurveyResult::class;
  protected $cancelSurveyResultDataType = '';
  
  public $cancelTime;

  
  public function setCancelSurveyResult(CancelSurveyResult $cancelSurveyResult)
  {
    $this->cancelSurveyResult = $cancelSurveyResult;
  }
  
  public function getCancelSurveyResult()
  {
    return $this->cancelSurveyResult;
  }
  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
}


class_alias(UserInitiatedCancellation::class, 'Google_Service_AndroidPublisher_UserInitiatedCancellation');
