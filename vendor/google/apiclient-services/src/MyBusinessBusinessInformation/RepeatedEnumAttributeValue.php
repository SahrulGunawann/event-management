<?php


namespace Google\Service\MyBusinessBusinessInformation;

class RepeatedEnumAttributeValue extends \Google\Collection
{
  protected $collection_key = 'unsetValues';
  
  public $setValues;
  
  public $unsetValues;

  
  public function setSetValues($setValues)
  {
    $this->setValues = $setValues;
  }
  
  public function getSetValues()
  {
    return $this->setValues;
  }
  
  public function setUnsetValues($unsetValues)
  {
    $this->unsetValues = $unsetValues;
  }
  
  public function getUnsetValues()
  {
    return $this->unsetValues;
  }
}


class_alias(RepeatedEnumAttributeValue::class, 'Google_Service_MyBusinessBusinessInformation_RepeatedEnumAttributeValue');
