<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAssistantFeedbackContextFeedbackChip extends \Google\Model
{
  
  public $feedbackChipType;
  
  public $state;

  
  public function setFeedbackChipType($feedbackChipType)
  {
    $this->feedbackChipType = $feedbackChipType;
  }
  
  public function getFeedbackChipType()
  {
    return $this->feedbackChipType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AppsDynamiteSharedAssistantFeedbackContextFeedbackChip::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAssistantFeedbackContextFeedbackChip');
