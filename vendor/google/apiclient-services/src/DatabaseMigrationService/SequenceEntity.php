<?php


namespace Google\Service\DatabaseMigrationService;

class SequenceEntity extends \Google\Model
{
  
  public $cache;
  
  public $customFeatures;
  
  public $cycle;
  
  public $increment;
  
  public $maxValue;
  
  public $minValue;
  
  public $startValue;

  
  public function setCache($cache)
  {
    $this->cache = $cache;
  }
  
  public function getCache()
  {
    return $this->cache;
  }
  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setCycle($cycle)
  {
    $this->cycle = $cycle;
  }
  
  public function getCycle()
  {
    return $this->cycle;
  }
  
  public function setIncrement($increment)
  {
    $this->increment = $increment;
  }
  
  public function getIncrement()
  {
    return $this->increment;
  }
  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setStartValue($startValue)
  {
    $this->startValue = $startValue;
  }
  
  public function getStartValue()
  {
    return $this->startValue;
  }
}


class_alias(SequenceEntity::class, 'Google_Service_DatabaseMigrationService_SequenceEntity');
