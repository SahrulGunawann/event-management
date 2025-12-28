<?php


namespace Google\Service\Dfareporting;

class LookbackConfiguration extends \Google\Model
{
  
  public $clickDuration;
  
  public $postImpressionActivitiesDuration;

  
  public function setClickDuration($clickDuration)
  {
    $this->clickDuration = $clickDuration;
  }
  
  public function getClickDuration()
  {
    return $this->clickDuration;
  }
  
  public function setPostImpressionActivitiesDuration($postImpressionActivitiesDuration)
  {
    $this->postImpressionActivitiesDuration = $postImpressionActivitiesDuration;
  }
  
  public function getPostImpressionActivitiesDuration()
  {
    return $this->postImpressionActivitiesDuration;
  }
}


class_alias(LookbackConfiguration::class, 'Google_Service_Dfareporting_LookbackConfiguration');
