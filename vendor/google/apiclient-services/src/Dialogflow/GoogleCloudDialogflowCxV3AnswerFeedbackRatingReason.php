<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AnswerFeedbackRatingReason extends \Google\Collection
{
  protected $collection_key = 'reasonLabels';
  
  public $feedback;
  
  public $reasonLabels;

  
  public function setFeedback($feedback)
  {
    $this->feedback = $feedback;
  }
  
  public function getFeedback()
  {
    return $this->feedback;
  }
  
  public function setReasonLabels($reasonLabels)
  {
    $this->reasonLabels = $reasonLabels;
  }
  
  public function getReasonLabels()
  {
    return $this->reasonLabels;
  }
}


class_alias(GoogleCloudDialogflowCxV3AnswerFeedbackRatingReason::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AnswerFeedbackRatingReason');
