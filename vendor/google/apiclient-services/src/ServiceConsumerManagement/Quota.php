<?php


namespace Google\Service\ServiceConsumerManagement;

class Quota extends \Google\Collection
{
  protected $collection_key = 'metricRules';
  protected $limitsType = QuotaLimit::class;
  protected $limitsDataType = 'array';
  protected $metricRulesType = MetricRule::class;
  protected $metricRulesDataType = 'array';

  
  public function setLimits($limits)
  {
    $this->limits = $limits;
  }
  
  public function getLimits()
  {
    return $this->limits;
  }
  
  public function setMetricRules($metricRules)
  {
    $this->metricRules = $metricRules;
  }
  
  public function getMetricRules()
  {
    return $this->metricRules;
  }
}


class_alias(Quota::class, 'Google_Service_ServiceConsumerManagement_Quota');
