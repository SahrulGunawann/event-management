<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaConditionQueryTerm extends \Google\Model
{
  
  public $fullMatch;
  
  public $value;

  
  public function setFullMatch($fullMatch)
  {
    $this->fullMatch = $fullMatch;
  }
  
  public function getFullMatch()
  {
    return $this->fullMatch;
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


class_alias(GoogleCloudDiscoveryengineV1alphaConditionQueryTerm::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaConditionQueryTerm');
