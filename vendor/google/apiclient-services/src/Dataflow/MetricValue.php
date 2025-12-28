<?php


namespace Google\Service\Dataflow;

class MetricValue extends \Google\Model
{
  
  public $metric;
  
  public $metricLabels;
  protected $valueGauge64Type = DataflowGaugeValue::class;
  protected $valueGauge64DataType = '';
  protected $valueHistogramType = DataflowHistogramValue::class;
  protected $valueHistogramDataType = '';
  
  public $valueInt64;

  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setMetricLabels($metricLabels)
  {
    $this->metricLabels = $metricLabels;
  }
  
  public function getMetricLabels()
  {
    return $this->metricLabels;
  }
  
  public function setValueGauge64(DataflowGaugeValue $valueGauge64)
  {
    $this->valueGauge64 = $valueGauge64;
  }
  
  public function getValueGauge64()
  {
    return $this->valueGauge64;
  }
  
  public function setValueHistogram(DataflowHistogramValue $valueHistogram)
  {
    $this->valueHistogram = $valueHistogram;
  }
  
  public function getValueHistogram()
  {
    return $this->valueHistogram;
  }
  
  public function setValueInt64($valueInt64)
  {
    $this->valueInt64 = $valueInt64;
  }
  
  public function getValueInt64()
  {
    return $this->valueInt64;
  }
}


class_alias(MetricValue::class, 'Google_Service_Dataflow_MetricValue');
