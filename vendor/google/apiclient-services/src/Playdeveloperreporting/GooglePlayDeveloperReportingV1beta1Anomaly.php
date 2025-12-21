<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1Anomaly extends \Google\Collection
{
  protected $collection_key = 'dimensions';
  protected $dimensionsType = GooglePlayDeveloperReportingV1beta1DimensionValue::class;
  protected $dimensionsDataType = 'array';
  protected $metricType = GooglePlayDeveloperReportingV1beta1MetricValue::class;
  protected $metricDataType = '';
  
  public $metricSet;
  
  public $name;
  protected $timelineSpecType = GooglePlayDeveloperReportingV1beta1TimelineSpec::class;
  protected $timelineSpecDataType = '';

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setMetric(GooglePlayDeveloperReportingV1beta1MetricValue $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setMetricSet($metricSet)
  {
    $this->metricSet = $metricSet;
  }
  
  public function getMetricSet()
  {
    return $this->metricSet;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTimelineSpec(GooglePlayDeveloperReportingV1beta1TimelineSpec $timelineSpec)
  {
    $this->timelineSpec = $timelineSpec;
  }
  
  public function getTimelineSpec()
  {
    return $this->timelineSpec;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1Anomaly::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1Anomaly');
