<?php


namespace Google\Service\CloudBuild;

class ResultValue extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_ARRAY = 'ARRAY';
  
  public const TYPE_OBJECT = 'OBJECT';
  protected $collection_key = 'arrayVal';
  
  public $arrayVal;
  
  public $objectVal;
  
  public $stringVal;
  
  public $type;

  
  public function setArrayVal($arrayVal)
  {
    $this->arrayVal = $arrayVal;
  }
  
  public function getArrayVal()
  {
    return $this->arrayVal;
  }
  
  public function setObjectVal($objectVal)
  {
    $this->objectVal = $objectVal;
  }
  
  public function getObjectVal()
  {
    return $this->objectVal;
  }
  
  public function setStringVal($stringVal)
  {
    $this->stringVal = $stringVal;
  }
  
  public function getStringVal()
  {
    return $this->stringVal;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ResultValue::class, 'Google_Service_CloudBuild_ResultValue');
