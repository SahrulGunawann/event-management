<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Interval extends \Google\Model
{
  
  public $exclusiveMaximum;
  
  public $exclusiveMinimum;
  
  public $maximum;
  
  public $minimum;

  public function setExclusiveMaximum($exclusiveMaximum)
  {
    $this->exclusiveMaximum = $exclusiveMaximum;
  }
  public function getExclusiveMaximum()
  {
    return $this->exclusiveMaximum;
  }
  public function setExclusiveMinimum($exclusiveMinimum)
  {
    $this->exclusiveMinimum = $exclusiveMinimum;
  }
  public function getExclusiveMinimum()
  {
    return $this->exclusiveMinimum;
  }
  public function setMaximum($maximum)
  {
    $this->maximum = $maximum;
  }
  public function getMaximum()
  {
    return $this->maximum;
  }
  public function setMinimum($minimum)
  {
    $this->minimum = $minimum;
  }
  public function getMinimum()
  {
    return $this->minimum;
  }
}


class_alias(GoogleCloudRetailV2Interval::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Interval');
