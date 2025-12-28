<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConditionQueryTerm extends \Google\Model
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


class_alias(GoogleCloudRetailV2ConditionQueryTerm::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConditionQueryTerm');
