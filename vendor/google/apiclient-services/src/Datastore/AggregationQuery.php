<?php


namespace Google\Service\Datastore;

class AggregationQuery extends \Google\Collection
{
  protected $collection_key = 'aggregations';
  protected $aggregationsType = Aggregation::class;
  protected $aggregationsDataType = 'array';
  protected $nestedQueryType = Query::class;
  protected $nestedQueryDataType = '';

  
  public function setAggregations($aggregations)
  {
    $this->aggregations = $aggregations;
  }
  
  public function getAggregations()
  {
    return $this->aggregations;
  }
  
  public function setNestedQuery(Query $nestedQuery)
  {
    $this->nestedQuery = $nestedQuery;
  }
  
  public function getNestedQuery()
  {
    return $this->nestedQuery;
  }
}


class_alias(AggregationQuery::class, 'Google_Service_Datastore_AggregationQuery');
