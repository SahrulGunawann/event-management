<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1InsightStateInfo extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ACCEPTED = 'ACCEPTED';
  
  public const STATE_DISMISSED = 'DISMISSED';
  
  public $state;
  
  public $stateMetadata;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMetadata($stateMetadata)
  {
    $this->stateMetadata = $stateMetadata;
  }
  
  public function getStateMetadata()
  {
    return $this->stateMetadata;
  }
}


class_alias(GoogleCloudRecommenderV1InsightStateInfo::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1InsightStateInfo');
