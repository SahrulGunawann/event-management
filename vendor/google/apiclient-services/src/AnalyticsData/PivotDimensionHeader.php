<?php


namespace Google\Service\AnalyticsData;

class PivotDimensionHeader extends \Google\Collection
{
  protected $collection_key = 'dimensionValues';
  protected $dimensionValuesType = DimensionValue::class;
  protected $dimensionValuesDataType = 'array';

  
  public function setDimensionValues($dimensionValues)
  {
    $this->dimensionValues = $dimensionValues;
  }
  
  public function getDimensionValues()
  {
    return $this->dimensionValues;
  }
}


class_alias(PivotDimensionHeader::class, 'Google_Service_AnalyticsData_PivotDimensionHeader');
