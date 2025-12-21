<?php


namespace Google\Service\FirebaseRules;

class Arg extends \Google\Model
{
  protected $anyValueType = FirebaserulesEmpty::class;
  protected $anyValueDataType = '';
  
  public $exactValue;

  
  public function setAnyValue(FirebaserulesEmpty $anyValue)
  {
    $this->anyValue = $anyValue;
  }
  
  public function getAnyValue()
  {
    return $this->anyValue;
  }
  
  public function setExactValue($exactValue)
  {
    $this->exactValue = $exactValue;
  }
  
  public function getExactValue()
  {
    return $this->exactValue;
  }
}


class_alias(Arg::class, 'Google_Service_FirebaseRules_Arg');
