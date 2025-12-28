<?php


namespace Google\Service\DisplayVideo;

class VideoAdSequenceSettings extends \Google\Collection
{
  
  public const MINIMUM_DURATION_VIDEO_AD_SEQUENCE_MINIMUM_DURATION_UNSPECIFIED = 'VIDEO_AD_SEQUENCE_MINIMUM_DURATION_UNSPECIFIED';
  
  public const MINIMUM_DURATION_VIDEO_AD_SEQUENCE_MINIMUM_DURATION_WEEK = 'VIDEO_AD_SEQUENCE_MINIMUM_DURATION_WEEK';
  
  public const MINIMUM_DURATION_VIDEO_AD_SEQUENCE_MINIMUM_DURATION_MONTH = 'VIDEO_AD_SEQUENCE_MINIMUM_DURATION_MONTH';
  protected $collection_key = 'steps';
  
  public $minimumDuration;
  protected $stepsType = VideoAdSequenceStep::class;
  protected $stepsDataType = 'array';

  
  public function setMinimumDuration($minimumDuration)
  {
    $this->minimumDuration = $minimumDuration;
  }
  
  public function getMinimumDuration()
  {
    return $this->minimumDuration;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
}


class_alias(VideoAdSequenceSettings::class, 'Google_Service_DisplayVideo_VideoAdSequenceSettings');
