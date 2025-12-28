<?php


namespace Google\Service\DisplayVideo;

class TrackingFloodlightActivityConfig extends \Google\Model
{
  
  public $floodlightActivityId;
  
  public $postClickLookbackWindowDays;
  
  public $postViewLookbackWindowDays;

  
  public function setFloodlightActivityId($floodlightActivityId)
  {
    $this->floodlightActivityId = $floodlightActivityId;
  }
  
  public function getFloodlightActivityId()
  {
    return $this->floodlightActivityId;
  }
  
  public function setPostClickLookbackWindowDays($postClickLookbackWindowDays)
  {
    $this->postClickLookbackWindowDays = $postClickLookbackWindowDays;
  }
  
  public function getPostClickLookbackWindowDays()
  {
    return $this->postClickLookbackWindowDays;
  }
  
  public function setPostViewLookbackWindowDays($postViewLookbackWindowDays)
  {
    $this->postViewLookbackWindowDays = $postViewLookbackWindowDays;
  }
  
  public function getPostViewLookbackWindowDays()
  {
    return $this->postViewLookbackWindowDays;
  }
}


class_alias(TrackingFloodlightActivityConfig::class, 'Google_Service_DisplayVideo_TrackingFloodlightActivityConfig');
