<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StringRestrictions extends \Google\Collection
{
  protected $collection_key = 'allowedValues';
  
  public $allowedValues;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
}


class_alias(StringRestrictions::class, 'Google_Service_CloudAlloyDBAdmin_StringRestrictions');
