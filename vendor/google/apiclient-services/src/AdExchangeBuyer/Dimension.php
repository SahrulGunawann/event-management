<?php


namespace Google\Service\AdExchangeBuyer;

class Dimension extends \Google\Collection
{
  protected $collection_key = 'dimensionValues';
  public $dimensionType;
  protected $dimensionValuesType = DimensionDimensionValue::class;
  protected $dimensionValuesDataType = 'array';

  public function setDimensionType($dimensionType)
  {
    $this->dimensionType = $dimensionType;
  }
  public function getDimensionType()
  {
    return $this->dimensionType;
  }
  
  public function setDimensionValues($dimensionValues)
  {
    $this->dimensionValues = $dimensionValues;
  }
  
  public function getDimensionValues()
  {
    return $this->dimensionValues;
  }
}


class_alias(Dimension::class, 'Google_Service_AdExchangeBuyer_Dimension');
