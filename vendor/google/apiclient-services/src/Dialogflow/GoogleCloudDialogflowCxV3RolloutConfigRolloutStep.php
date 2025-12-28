<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RolloutConfigRolloutStep extends \Google\Model
{
  
  public $displayName;
  
  public $minDuration;
  
  public $trafficPercent;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMinDuration($minDuration)
  {
    $this->minDuration = $minDuration;
  }
  
  public function getMinDuration()
  {
    return $this->minDuration;
  }
  
  public function setTrafficPercent($trafficPercent)
  {
    $this->trafficPercent = $trafficPercent;
  }
  
  public function getTrafficPercent()
  {
    return $this->trafficPercent;
  }
}


class_alias(GoogleCloudDialogflowCxV3RolloutConfigRolloutStep::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RolloutConfigRolloutStep');
