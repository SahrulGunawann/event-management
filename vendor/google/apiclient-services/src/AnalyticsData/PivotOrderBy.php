<?php


namespace Google\Service\AnalyticsData;

class PivotOrderBy extends \Google\Collection
{
  protected $collection_key = 'pivotSelections';
  
  public $metricName;
  protected $pivotSelectionsType = PivotSelection::class;
  protected $pivotSelectionsDataType = 'array';

  
  public function setMetricName($metricName)
  {
    $this->metricName = $metricName;
  }
  
  public function getMetricName()
  {
    return $this->metricName;
  }
  
  public function setPivotSelections($pivotSelections)
  {
    $this->pivotSelections = $pivotSelections;
  }
  
  public function getPivotSelections()
  {
    return $this->pivotSelections;
  }
}


class_alias(PivotOrderBy::class, 'Google_Service_AnalyticsData_PivotOrderBy');
