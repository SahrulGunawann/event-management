<?php


namespace Google\Service\AnalyticsReporting;

class PivotValueRegion extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(PivotValueRegion::class, 'Google_Service_AnalyticsReporting_PivotValueRegion');
