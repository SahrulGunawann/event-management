<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IndexDatapointNumericRestriction extends \Google\Model
{
  
  public const OP_OPERATOR_UNSPECIFIED = 'OPERATOR_UNSPECIFIED';
  
  public const OP_LESS = 'LESS';
  
  public const OP_LESS_EQUAL = 'LESS_EQUAL';
  
  public const OP_EQUAL = 'EQUAL';
  
  public const OP_GREATER_EQUAL = 'GREATER_EQUAL';
  
  public const OP_GREATER = 'GREATER';
  
  public const OP_NOT_EQUAL = 'NOT_EQUAL';
  
  public $namespace;
  
  public $op;
  
  public $valueDouble;
  
  public $valueFloat;
  
  public $valueInt;

  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
  
  public function setOp($op)
  {
    $this->op = $op;
  }
  
  public function getOp()
  {
    return $this->op;
  }
  public function setValueDouble($valueDouble)
  {
    $this->valueDouble = $valueDouble;
  }
  public function getValueDouble()
  {
    return $this->valueDouble;
  }
  
  public function setValueFloat($valueFloat)
  {
    $this->valueFloat = $valueFloat;
  }
  
  public function getValueFloat()
  {
    return $this->valueFloat;
  }
  
  public function setValueInt($valueInt)
  {
    $this->valueInt = $valueInt;
  }
  
  public function getValueInt()
  {
    return $this->valueInt;
  }
}


class_alias(GoogleCloudAiplatformV1IndexDatapointNumericRestriction::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IndexDatapointNumericRestriction');
