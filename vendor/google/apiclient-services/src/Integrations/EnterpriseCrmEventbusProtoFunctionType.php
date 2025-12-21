<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoFunctionType extends \Google\Model
{
  protected $baseFunctionType = EnterpriseCrmEventbusProtoBaseFunction::class;
  protected $baseFunctionDataType = '';
  protected $booleanArrayFunctionType = EnterpriseCrmEventbusProtoBooleanArrayFunction::class;
  protected $booleanArrayFunctionDataType = '';
  protected $booleanFunctionType = EnterpriseCrmEventbusProtoBooleanFunction::class;
  protected $booleanFunctionDataType = '';
  protected $doubleArrayFunctionType = EnterpriseCrmEventbusProtoDoubleArrayFunction::class;
  protected $doubleArrayFunctionDataType = '';
  protected $doubleFunctionType = EnterpriseCrmEventbusProtoDoubleFunction::class;
  protected $doubleFunctionDataType = '';
  protected $intArrayFunctionType = EnterpriseCrmEventbusProtoIntArrayFunction::class;
  protected $intArrayFunctionDataType = '';
  protected $intFunctionType = EnterpriseCrmEventbusProtoIntFunction::class;
  protected $intFunctionDataType = '';
  protected $jsonFunctionType = EnterpriseCrmEventbusProtoJsonFunction::class;
  protected $jsonFunctionDataType = '';
  protected $protoArrayFunctionType = EnterpriseCrmEventbusProtoProtoArrayFunction::class;
  protected $protoArrayFunctionDataType = '';
  protected $protoFunctionType = EnterpriseCrmEventbusProtoProtoFunction::class;
  protected $protoFunctionDataType = '';
  protected $stringArrayFunctionType = EnterpriseCrmEventbusProtoStringArrayFunction::class;
  protected $stringArrayFunctionDataType = '';
  protected $stringFunctionType = EnterpriseCrmEventbusProtoStringFunction::class;
  protected $stringFunctionDataType = '';

  
  public function setBaseFunction(EnterpriseCrmEventbusProtoBaseFunction $baseFunction)
  {
    $this->baseFunction = $baseFunction;
  }
  
  public function getBaseFunction()
  {
    return $this->baseFunction;
  }
  
  public function setBooleanArrayFunction(EnterpriseCrmEventbusProtoBooleanArrayFunction $booleanArrayFunction)
  {
    $this->booleanArrayFunction = $booleanArrayFunction;
  }
  
  public function getBooleanArrayFunction()
  {
    return $this->booleanArrayFunction;
  }
  
  public function setBooleanFunction(EnterpriseCrmEventbusProtoBooleanFunction $booleanFunction)
  {
    $this->booleanFunction = $booleanFunction;
  }
  
  public function getBooleanFunction()
  {
    return $this->booleanFunction;
  }
  
  public function setDoubleArrayFunction(EnterpriseCrmEventbusProtoDoubleArrayFunction $doubleArrayFunction)
  {
    $this->doubleArrayFunction = $doubleArrayFunction;
  }
  
  public function getDoubleArrayFunction()
  {
    return $this->doubleArrayFunction;
  }
  
  public function setDoubleFunction(EnterpriseCrmEventbusProtoDoubleFunction $doubleFunction)
  {
    $this->doubleFunction = $doubleFunction;
  }
  
  public function getDoubleFunction()
  {
    return $this->doubleFunction;
  }
  
  public function setIntArrayFunction(EnterpriseCrmEventbusProtoIntArrayFunction $intArrayFunction)
  {
    $this->intArrayFunction = $intArrayFunction;
  }
  
  public function getIntArrayFunction()
  {
    return $this->intArrayFunction;
  }
  
  public function setIntFunction(EnterpriseCrmEventbusProtoIntFunction $intFunction)
  {
    $this->intFunction = $intFunction;
  }
  
  public function getIntFunction()
  {
    return $this->intFunction;
  }
  
  public function setJsonFunction(EnterpriseCrmEventbusProtoJsonFunction $jsonFunction)
  {
    $this->jsonFunction = $jsonFunction;
  }
  
  public function getJsonFunction()
  {
    return $this->jsonFunction;
  }
  
  public function setProtoArrayFunction(EnterpriseCrmEventbusProtoProtoArrayFunction $protoArrayFunction)
  {
    $this->protoArrayFunction = $protoArrayFunction;
  }
  
  public function getProtoArrayFunction()
  {
    return $this->protoArrayFunction;
  }
  
  public function setProtoFunction(EnterpriseCrmEventbusProtoProtoFunction $protoFunction)
  {
    $this->protoFunction = $protoFunction;
  }
  
  public function getProtoFunction()
  {
    return $this->protoFunction;
  }
  
  public function setStringArrayFunction(EnterpriseCrmEventbusProtoStringArrayFunction $stringArrayFunction)
  {
    $this->stringArrayFunction = $stringArrayFunction;
  }
  
  public function getStringArrayFunction()
  {
    return $this->stringArrayFunction;
  }
  
  public function setStringFunction(EnterpriseCrmEventbusProtoStringFunction $stringFunction)
  {
    $this->stringFunction = $stringFunction;
  }
  
  public function getStringFunction()
  {
    return $this->stringFunction;
  }
}


class_alias(EnterpriseCrmEventbusProtoFunctionType::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoFunctionType');
