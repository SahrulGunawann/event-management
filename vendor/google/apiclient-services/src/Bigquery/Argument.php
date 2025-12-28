<?php


namespace Google\Service\Bigquery;

class Argument extends \Google\Model
{
  
  public const ARGUMENT_KIND_ARGUMENT_KIND_UNSPECIFIED = 'ARGUMENT_KIND_UNSPECIFIED';
  
  public const ARGUMENT_KIND_FIXED_TYPE = 'FIXED_TYPE';
  
  public const ARGUMENT_KIND_ANY_TYPE = 'ANY_TYPE';
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_IN = 'IN';
  
  public const MODE_OUT = 'OUT';
  
  public const MODE_INOUT = 'INOUT';
  
  public $argumentKind;
  protected $dataTypeType = StandardSqlDataType::class;
  protected $dataTypeDataType = '';
  
  public $isAggregate;
  
  public $mode;
  
  public $name;

  
  public function setArgumentKind($argumentKind)
  {
    $this->argumentKind = $argumentKind;
  }
  
  public function getArgumentKind()
  {
    return $this->argumentKind;
  }
  
  public function setDataType(StandardSqlDataType $dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setIsAggregate($isAggregate)
  {
    $this->isAggregate = $isAggregate;
  }
  
  public function getIsAggregate()
  {
    return $this->isAggregate;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Argument::class, 'Google_Service_Bigquery_Argument');
