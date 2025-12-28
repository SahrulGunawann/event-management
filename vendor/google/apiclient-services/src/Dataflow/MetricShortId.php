<?php


namespace Google\Service\Dataflow;

class MetricShortId extends \Google\Model
{
  
  public $metricIndex;
  
  public $shortId;

  
  public function setMetricIndex($metricIndex)
  {
    $this->metricIndex = $metricIndex;
  }
  
  public function getMetricIndex()
  {
    return $this->metricIndex;
  }
  
  public function setShortId($shortId)
  {
    $this->shortId = $shortId;
  }
  
  public function getShortId()
  {
    return $this->shortId;
  }
}


class_alias(MetricShortId::class, 'Google_Service_Dataflow_MetricShortId');
