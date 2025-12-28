<?php


namespace Google\Service\DisplayVideo;

class VideoAdSequenceStep extends \Google\Model
{
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_UNSPECIFIED = 'INTERACTION_TYPE_UNSPECIFIED';
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_PAID_VIEW = 'INTERACTION_TYPE_PAID_VIEW';
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_SKIP = 'INTERACTION_TYPE_SKIP';
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_IMPRESSION = 'INTERACTION_TYPE_IMPRESSION';
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_ENGAGED_IMPRESSION = 'INTERACTION_TYPE_ENGAGED_IMPRESSION';
  
  public $adGroupId;
  
  public $interactionType;
  
  public $previousStepId;
  
  public $stepId;

  
  public function setAdGroupId($adGroupId)
  {
    $this->adGroupId = $adGroupId;
  }
  
  public function getAdGroupId()
  {
    return $this->adGroupId;
  }
  
  public function setInteractionType($interactionType)
  {
    $this->interactionType = $interactionType;
  }
  
  public function getInteractionType()
  {
    return $this->interactionType;
  }
  
  public function setPreviousStepId($previousStepId)
  {
    $this->previousStepId = $previousStepId;
  }
  
  public function getPreviousStepId()
  {
    return $this->previousStepId;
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


class_alias(VideoAdSequenceStep::class, 'Google_Service_DisplayVideo_VideoAdSequenceStep');
