<?php


namespace Google\Service\FirebaseRules;

class Result extends \Google\Model
{
  protected $undefinedType = FirebaserulesEmpty::class;
  protected $undefinedDataType = '';
  
  public $value;

  
  public function setUndefined(FirebaserulesEmpty $undefined)
  {
    $this->undefined = $undefined;
  }
  
  public function getUndefined()
  {
    return $this->undefined;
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


class_alias(Result::class, 'Google_Service_FirebaseRules_Result');
