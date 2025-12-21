<?php


namespace Google\Service\Datastore;

class AggregationResult extends \Google\Model
{
  protected $aggregatePropertiesType = Value::class;
  protected $aggregatePropertiesDataType = 'map';

  
  public function setAggregateProperties($aggregateProperties)
  {
    $this->aggregateProperties = $aggregateProperties;
  }
  
  public function getAggregateProperties()
  {
    return $this->aggregateProperties;
  }
}


class_alias(AggregationResult::class, 'Google_Service_Datastore_AggregationResult');
