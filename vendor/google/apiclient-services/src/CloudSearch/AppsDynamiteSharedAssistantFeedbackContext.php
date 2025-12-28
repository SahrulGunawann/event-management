<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAssistantFeedbackContext extends \Google\Collection
{
  protected $collection_key = 'feedbackChips';
  protected $feedbackChipsType = AppsDynamiteSharedAssistantFeedbackContextFeedbackChip::class;
  protected $feedbackChipsDataType = 'array';
  
  public $thumbsFeedback;

  
  public function setFeedbackChips($feedbackChips)
  {
    $this->feedbackChips = $feedbackChips;
  }
  
  public function getFeedbackChips()
  {
    return $this->feedbackChips;
  }
  
  public function setThumbsFeedback($thumbsFeedback)
  {
    $this->thumbsFeedback = $thumbsFeedback;
  }
  
  public function getThumbsFeedback()
  {
    return $this->thumbsFeedback;
  }
}


class_alias(AppsDynamiteSharedAssistantFeedbackContext::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAssistantFeedbackContext');
