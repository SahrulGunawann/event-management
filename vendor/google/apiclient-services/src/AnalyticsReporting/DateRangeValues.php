<?php


namespace Google\Service\AnalyticsReporting;

class DateRangeValues extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $pivotValueRegionsType = PivotValueRegion::class;
  protected $pivotValueRegionsDataType = 'array';
  
  public $values;

  
  public function setPivotValueRegions($pivotValueRegions)
  {
    $this->pivotValueRegions = $pivotValueRegions;
  }
  
  public function getPivotValueRegions()
  {
    return $this->pivotValueRegions;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(DateRangeValues::class, 'Google_Service_AnalyticsReporting_DateRangeValues');
