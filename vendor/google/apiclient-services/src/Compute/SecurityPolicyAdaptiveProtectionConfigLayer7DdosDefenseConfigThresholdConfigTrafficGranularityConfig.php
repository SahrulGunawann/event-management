<?php


namespace Google\Service\Compute;

class SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfigTrafficGranularityConfig extends \Google\Model
{
  public const TYPE_HTTP_HEADER_HOST = 'HTTP_HEADER_HOST';
  public const TYPE_HTTP_PATH = 'HTTP_PATH';
  public const TYPE_UNSPECIFIED_TYPE = 'UNSPECIFIED_TYPE';
  
  public $enableEachUniqueValue;
  
  public $type;
  
  public $value;

  
  public function setEnableEachUniqueValue($enableEachUniqueValue)
  {
    $this->enableEachUniqueValue = $enableEachUniqueValue;
  }
  
  public function getEnableEachUniqueValue()
  {
    return $this->enableEachUniqueValue;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfigTrafficGranularityConfig::class, 'Google_Service_Compute_SecurityPolicyAdaptiveProtectionConfigLayer7DdosDefenseConfigThresholdConfigTrafficGranularityConfig');
