<?php


namespace Google\Service\Firestore;

class AggregationResult extends \Google\Model
{
  protected $aggregateFieldsType = Value::class;
  protected $aggregateFieldsDataType = 'map';

  
  public function setAggregateFields($aggregateFields)
  {
    $this->aggregateFields = $aggregateFields;
  }
  
  public function getAggregateFields()
  {
    return $this->aggregateFields;
  }
}


class_alias(AggregationResult::class, 'Google_Service_Firestore_AggregationResult');
