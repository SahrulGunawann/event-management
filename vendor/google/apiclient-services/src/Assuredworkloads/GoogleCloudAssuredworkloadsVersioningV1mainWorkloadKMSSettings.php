<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsVersioningV1mainWorkloadKMSSettings extends \Google\Model
{
  
  public $nextRotationTime;
  
  public $rotationPeriod;

  
  public function setNextRotationTime($nextRotationTime)
  {
    $this->nextRotationTime = $nextRotationTime;
  }
  
  public function getNextRotationTime()
  {
    return $this->nextRotationTime;
  }
  
  public function setRotationPeriod($rotationPeriod)
  {
    $this->rotationPeriod = $rotationPeriod;
  }
  
  public function getRotationPeriod()
  {
    return $this->rotationPeriod;
  }
}


class_alias(GoogleCloudAssuredworkloadsVersioningV1mainWorkloadKMSSettings::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsVersioningV1mainWorkloadKMSSettings');
