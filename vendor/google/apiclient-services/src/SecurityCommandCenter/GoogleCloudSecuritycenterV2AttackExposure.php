<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AttackExposure extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CALCULATED = 'CALCULATED';
  
  public const STATE_NOT_CALCULATED = 'NOT_CALCULATED';
  
  public $attackExposureResult;
  
  public $exposedHighValueResourcesCount;
  
  public $exposedLowValueResourcesCount;
  
  public $exposedMediumValueResourcesCount;
  
  public $latestCalculationTime;
  
  public $score;
  
  public $state;

  
  public function setAttackExposureResult($attackExposureResult)
  {
    $this->attackExposureResult = $attackExposureResult;
  }
  
  public function getAttackExposureResult()
  {
    return $this->attackExposureResult;
  }
  
  public function setExposedHighValueResourcesCount($exposedHighValueResourcesCount)
  {
    $this->exposedHighValueResourcesCount = $exposedHighValueResourcesCount;
  }
  
  public function getExposedHighValueResourcesCount()
  {
    return $this->exposedHighValueResourcesCount;
  }
  
  public function setExposedLowValueResourcesCount($exposedLowValueResourcesCount)
  {
    $this->exposedLowValueResourcesCount = $exposedLowValueResourcesCount;
  }
  
  public function getExposedLowValueResourcesCount()
  {
    return $this->exposedLowValueResourcesCount;
  }
  
  public function setExposedMediumValueResourcesCount($exposedMediumValueResourcesCount)
  {
    $this->exposedMediumValueResourcesCount = $exposedMediumValueResourcesCount;
  }
  
  public function getExposedMediumValueResourcesCount()
  {
    return $this->exposedMediumValueResourcesCount;
  }
  
  public function setLatestCalculationTime($latestCalculationTime)
  {
    $this->latestCalculationTime = $latestCalculationTime;
  }
  
  public function getLatestCalculationTime()
  {
    return $this->latestCalculationTime;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudSecuritycenterV2AttackExposure::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AttackExposure');
