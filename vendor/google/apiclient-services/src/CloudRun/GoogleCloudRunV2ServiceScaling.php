<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ServiceScaling extends \Google\Model
{
  
  public const SCALING_MODE_SCALING_MODE_UNSPECIFIED = 'SCALING_MODE_UNSPECIFIED';
  
  public const SCALING_MODE_AUTOMATIC = 'AUTOMATIC';
  
  public const SCALING_MODE_MANUAL = 'MANUAL';
  
  public $manualInstanceCount;
  
  public $maxInstanceCount;
  
  public $minInstanceCount;
  
  public $scalingMode;

  
  public function setManualInstanceCount($manualInstanceCount)
  {
    $this->manualInstanceCount = $manualInstanceCount;
  }
  
  public function getManualInstanceCount()
  {
    return $this->manualInstanceCount;
  }
  
  public function setMaxInstanceCount($maxInstanceCount)
  {
    $this->maxInstanceCount = $maxInstanceCount;
  }
  
  public function getMaxInstanceCount()
  {
    return $this->maxInstanceCount;
  }
  
  public function setMinInstanceCount($minInstanceCount)
  {
    $this->minInstanceCount = $minInstanceCount;
  }
  
  public function getMinInstanceCount()
  {
    return $this->minInstanceCount;
  }
  
  public function setScalingMode($scalingMode)
  {
    $this->scalingMode = $scalingMode;
  }
  
  public function getScalingMode()
  {
    return $this->scalingMode;
  }
}


class_alias(GoogleCloudRunV2ServiceScaling::class, 'Google_Service_CloudRun_GoogleCloudRunV2ServiceScaling');
