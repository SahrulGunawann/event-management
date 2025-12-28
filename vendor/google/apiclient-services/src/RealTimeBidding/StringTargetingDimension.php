<?php


namespace Google\Service\RealTimeBidding;

class StringTargetingDimension extends \Google\Collection
{
  
  public const TARGETING_MODE_TARGETING_MODE_UNSPECIFIED = 'TARGETING_MODE_UNSPECIFIED';
  
  public const TARGETING_MODE_INCLUSIVE = 'INCLUSIVE';
  
  public const TARGETING_MODE_EXCLUSIVE = 'EXCLUSIVE';
  protected $collection_key = 'values';
  
  public $targetingMode;
  
  public $values;

  
  public function setTargetingMode($targetingMode)
  {
    $this->targetingMode = $targetingMode;
  }
  
  public function getTargetingMode()
  {
    return $this->targetingMode;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(StringTargetingDimension::class, 'Google_Service_RealTimeBidding_StringTargetingDimension');
