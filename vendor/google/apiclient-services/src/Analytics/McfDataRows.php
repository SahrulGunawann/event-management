<?php


namespace Google\Service\Analytics;

class McfDataRows extends \Google\Collection
{
  protected $collection_key = 'conversionPathValue';
  protected $conversionPathValueType = McfDataRowsConversionPathValue::class;
  protected $conversionPathValueDataType = 'array';
  
  public $primitiveValue;

  
  public function setConversionPathValue($conversionPathValue)
  {
    $this->conversionPathValue = $conversionPathValue;
  }
  
  public function getConversionPathValue()
  {
    return $this->conversionPathValue;
  }
  
  public function setPrimitiveValue($primitiveValue)
  {
    $this->primitiveValue = $primitiveValue;
  }
  
  public function getPrimitiveValue()
  {
    return $this->primitiveValue;
  }
}


class_alias(McfDataRows::class, 'Google_Service_Analytics_McfDataRows');
