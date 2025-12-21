<?php


namespace Google\Service\AdExchangeBuyer;

class TargetingValue extends \Google\Model
{
  protected $creativeSizeValueType = TargetingValueCreativeSize::class;
  protected $creativeSizeValueDataType = '';
  protected $dayPartTargetingValueType = TargetingValueDayPartTargeting::class;
  protected $dayPartTargetingValueDataType = '';
  protected $demogAgeCriteriaValueType = TargetingValueDemogAgeCriteria::class;
  protected $demogAgeCriteriaValueDataType = '';
  protected $demogGenderCriteriaValueType = TargetingValueDemogGenderCriteria::class;
  protected $demogGenderCriteriaValueDataType = '';
  public $longValue;
  protected $requestPlatformTargetingValueType = TargetingValueRequestPlatformTargeting::class;
  protected $requestPlatformTargetingValueDataType = '';
  public $stringValue;

  
  public function setCreativeSizeValue(TargetingValueCreativeSize $creativeSizeValue)
  {
    $this->creativeSizeValue = $creativeSizeValue;
  }
  
  public function getCreativeSizeValue()
  {
    return $this->creativeSizeValue;
  }
  
  public function setDayPartTargetingValue(TargetingValueDayPartTargeting $dayPartTargetingValue)
  {
    $this->dayPartTargetingValue = $dayPartTargetingValue;
  }
  
  public function getDayPartTargetingValue()
  {
    return $this->dayPartTargetingValue;
  }
  
  public function setDemogAgeCriteriaValue(TargetingValueDemogAgeCriteria $demogAgeCriteriaValue)
  {
    $this->demogAgeCriteriaValue = $demogAgeCriteriaValue;
  }
  
  public function getDemogAgeCriteriaValue()
  {
    return $this->demogAgeCriteriaValue;
  }
  
  public function setDemogGenderCriteriaValue(TargetingValueDemogGenderCriteria $demogGenderCriteriaValue)
  {
    $this->demogGenderCriteriaValue = $demogGenderCriteriaValue;
  }
  
  public function getDemogGenderCriteriaValue()
  {
    return $this->demogGenderCriteriaValue;
  }
  public function setLongValue($longValue)
  {
    $this->longValue = $longValue;
  }
  public function getLongValue()
  {
    return $this->longValue;
  }
  
  public function setRequestPlatformTargetingValue(TargetingValueRequestPlatformTargeting $requestPlatformTargetingValue)
  {
    $this->requestPlatformTargetingValue = $requestPlatformTargetingValue;
  }
  
  public function getRequestPlatformTargetingValue()
  {
    return $this->requestPlatformTargetingValue;
  }
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(TargetingValue::class, 'Google_Service_AdExchangeBuyer_TargetingValue');
