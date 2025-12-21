<?php


namespace Google\Service\AlertCenter;

class ListAlertFeedbackResponse extends \Google\Collection
{
  protected $collection_key = 'feedback';
  protected $feedbackType = AlertFeedback::class;
  protected $feedbackDataType = 'array';

  
  public function setFeedback($feedback)
  {
    $this->feedback = $feedback;
  }
  
  public function getFeedback()
  {
    return $this->feedback;
  }
}


class_alias(ListAlertFeedbackResponse::class, 'Google_Service_AlertCenter_ListAlertFeedbackResponse');
