<?php


namespace Google\Service\AnalyticsData;

class V1betaAudienceRow extends \Google\Collection
{
  protected $collection_key = 'dimensionValues';
  protected $dimensionValuesType = V1betaAudienceDimensionValue::class;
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


class_alias(V1betaAudienceRow::class, 'Google_Service_AnalyticsData_V1betaAudienceRow');
