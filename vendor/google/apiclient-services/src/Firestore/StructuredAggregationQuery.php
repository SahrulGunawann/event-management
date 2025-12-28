<?php


namespace Google\Service\Firestore;

class StructuredAggregationQuery extends \Google\Collection
{
  protected $collection_key = 'aggregations';
  protected $aggregationsType = Aggregation::class;
  protected $aggregationsDataType = 'array';
  protected $structuredQueryType = StructuredQuery::class;
  protected $structuredQueryDataType = '';

  
  public function setAggregations($aggregations)
  {
    $this->aggregations = $aggregations;
  }
  
  public function getAggregations()
  {
    return $this->aggregations;
  }
  
  public function setStructuredQuery(StructuredQuery $structuredQuery)
  {
    $this->structuredQuery = $structuredQuery;
  }
  
  public function getStructuredQuery()
  {
    return $this->structuredQuery;
  }
}


class_alias(StructuredAggregationQuery::class, 'Google_Service_Firestore_StructuredAggregationQuery');
