<?php


namespace Google\Service\ServiceConsumerManagement;

class MetricRule extends \Google\Model
{
  
  public $metricCosts;
  
  public $selector;

  
  public function setMetricCosts($metricCosts)
  {
    $this->metricCosts = $metricCosts;
  }
  
  public function getMetricCosts()
  {
    return $this->metricCosts;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(MetricRule::class, 'Google_Service_ServiceConsumerManagement_MetricRule');
