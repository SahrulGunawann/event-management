<?php


namespace Google\Service\Dataproc;

class SqlPlanMetric extends \Google\Model
{
  
  public $accumulatorId;
  
  public $metricType;
  
  public $name;

  
  public function setAccumulatorId($accumulatorId)
  {
    $this->accumulatorId = $accumulatorId;
  }
  
  public function getAccumulatorId()
  {
    return $this->accumulatorId;
  }
  
  public function setMetricType($metricType)
  {
    $this->metricType = $metricType;
  }
  
  public function getMetricType()
  {
    return $this->metricType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(SqlPlanMetric::class, 'Google_Service_Dataproc_SqlPlanMetric');
