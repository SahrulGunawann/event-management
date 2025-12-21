<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesClassificationMetrics extends \Google\Collection
{
  protected $collection_key = 'curveMetrics';
  protected $curveMetricsType = XPSTablesClassificationMetricsCurveMetrics::class;
  protected $curveMetricsDataType = 'array';

  
  public function setCurveMetrics($curveMetrics)
  {
    $this->curveMetrics = $curveMetrics;
  }
  
  public function getCurveMetrics()
  {
    return $this->curveMetrics;
  }
}


class_alias(XPSTablesClassificationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSTablesClassificationMetrics');
