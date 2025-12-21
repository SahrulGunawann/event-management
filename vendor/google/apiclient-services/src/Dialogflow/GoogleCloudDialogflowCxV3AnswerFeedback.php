<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AnswerFeedback extends \Google\Model
{
  
  public const RATING_RATING_UNSPECIFIED = 'RATING_UNSPECIFIED';
  
  public const RATING_THUMBS_UP = 'THUMBS_UP';
  
  public const RATING_THUMBS_DOWN = 'THUMBS_DOWN';
  
  public $customRating;
  
  public $rating;
  protected $ratingReasonType = GoogleCloudDialogflowCxV3AnswerFeedbackRatingReason::class;
  protected $ratingReasonDataType = '';

  
  public function setCustomRating($customRating)
  {
    $this->customRating = $customRating;
  }
  
  public function getCustomRating()
  {
    return $this->customRating;
  }
  
  public function setRating($rating)
  {
    $this->rating = $rating;
  }
  
  public function getRating()
  {
    return $this->rating;
  }
  
  public function setRatingReason(GoogleCloudDialogflowCxV3AnswerFeedbackRatingReason $ratingReason)
  {
    $this->ratingReason = $ratingReason;
  }
  
  public function getRatingReason()
  {
    return $this->ratingReason;
  }
}


class_alias(GoogleCloudDialogflowCxV3AnswerFeedback::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AnswerFeedback');
