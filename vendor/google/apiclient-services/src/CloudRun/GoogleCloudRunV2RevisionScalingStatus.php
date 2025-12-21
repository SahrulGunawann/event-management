<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2RevisionScalingStatus extends \Google\Model
{
  
  public $desiredMinInstanceCount;

  
  public function setDesiredMinInstanceCount($desiredMinInstanceCount)
  {
    $this->desiredMinInstanceCount = $desiredMinInstanceCount;
  }
  
  public function getDesiredMinInstanceCount()
  {
    return $this->desiredMinInstanceCount;
  }
}


class_alias(GoogleCloudRunV2RevisionScalingStatus::class, 'Google_Service_CloudRun_GoogleCloudRunV2RevisionScalingStatus');
