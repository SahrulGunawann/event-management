<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1beta1WorkloadKMSSettings extends \Google\Model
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


class_alias(GoogleCloudAssuredworkloadsV1beta1WorkloadKMSSettings::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1beta1WorkloadKMSSettings');
