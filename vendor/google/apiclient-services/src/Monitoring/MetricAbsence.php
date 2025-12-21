<?php


namespace Google\Service\Monitoring;

class MetricAbsence extends \Google\Collection
{
  protected $collection_key = 'aggregations';
  protected $aggregationsType = Aggregation::class;
  protected $aggregationsDataType = 'array';
  
  public $duration;
  
  public $filter;
  protected $triggerType = Trigger::class;
  protected $triggerDataType = '';

  
  public function setAggregations($aggregations)
  {
    $this->aggregations = $aggregations;
  }
  
  public function getAggregations()
  {
    return $this->aggregations;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setTrigger(Trigger $trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(MetricAbsence::class, 'Google_Service_Monitoring_MetricAbsence');
