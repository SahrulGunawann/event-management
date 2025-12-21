<?php


namespace Google\Service\SQLAdmin;

class ReadPoolAutoScaleConfig extends \Google\Collection
{
  protected $collection_key = 'targetMetrics';
  
  public $disableScaleIn;
  
  public $enabled;
  
  public $maxNodeCount;
  
  public $minNodeCount;
  
  public $scaleInCooldownSeconds;
  
  public $scaleOutCooldownSeconds;
  protected $targetMetricsType = TargetMetric::class;
  protected $targetMetricsDataType = 'array';

  
  public function setDisableScaleIn($disableScaleIn)
  {
    $this->disableScaleIn = $disableScaleIn;
  }
  
  public function getDisableScaleIn()
  {
    return $this->disableScaleIn;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMaxNodeCount($maxNodeCount)
  {
    $this->maxNodeCount = $maxNodeCount;
  }
  
  public function getMaxNodeCount()
  {
    return $this->maxNodeCount;
  }
  
  public function setMinNodeCount($minNodeCount)
  {
    $this->minNodeCount = $minNodeCount;
  }
  
  public function getMinNodeCount()
  {
    return $this->minNodeCount;
  }
  
  public function setScaleInCooldownSeconds($scaleInCooldownSeconds)
  {
    $this->scaleInCooldownSeconds = $scaleInCooldownSeconds;
  }
  
  public function getScaleInCooldownSeconds()
  {
    return $this->scaleInCooldownSeconds;
  }
  
  public function setScaleOutCooldownSeconds($scaleOutCooldownSeconds)
  {
    $this->scaleOutCooldownSeconds = $scaleOutCooldownSeconds;
  }
  
  public function getScaleOutCooldownSeconds()
  {
    return $this->scaleOutCooldownSeconds;
  }
  
  public function setTargetMetrics($targetMetrics)
  {
    $this->targetMetrics = $targetMetrics;
  }
  
  public function getTargetMetrics()
  {
    return $this->targetMetrics;
  }
}


class_alias(ReadPoolAutoScaleConfig::class, 'Google_Service_SQLAdmin_ReadPoolAutoScaleConfig');
