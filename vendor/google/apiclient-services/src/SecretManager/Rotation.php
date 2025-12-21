<?php


namespace Google\Service\SecretManager;

class Rotation extends \Google\Model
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


class_alias(Rotation::class, 'Google_Service_SecretManager_Rotation');
