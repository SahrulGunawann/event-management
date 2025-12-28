<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTransformExpression extends \Google\Collection
{
  protected $collection_key = 'transformationFunctions';
  protected $initialValueType = EnterpriseCrmEventbusProtoBaseValue::class;
  protected $initialValueDataType = '';
  protected $transformationFunctionsType = EnterpriseCrmEventbusProtoFunction::class;
  protected $transformationFunctionsDataType = 'array';

  
  public function setInitialValue(EnterpriseCrmEventbusProtoBaseValue $initialValue)
  {
    $this->initialValue = $initialValue;
  }
  
  public function getInitialValue()
  {
    return $this->initialValue;
  }
  
  public function setTransformationFunctions($transformationFunctions)
  {
    $this->transformationFunctions = $transformationFunctions;
  }
  
  public function getTransformationFunctions()
  {
    return $this->transformationFunctions;
  }
}


class_alias(EnterpriseCrmEventbusProtoTransformExpression::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTransformExpression');
