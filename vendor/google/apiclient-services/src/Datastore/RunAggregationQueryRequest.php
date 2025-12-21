<?php


namespace Google\Service\Datastore;

class RunAggregationQueryRequest extends \Google\Model
{
  protected $aggregationQueryType = AggregationQuery::class;
  protected $aggregationQueryDataType = '';
  
  public $databaseId;
  protected $explainOptionsType = ExplainOptions::class;
  protected $explainOptionsDataType = '';
  protected $gqlQueryType = GqlQuery::class;
  protected $gqlQueryDataType = '';
  protected $partitionIdType = PartitionId::class;
  protected $partitionIdDataType = '';
  protected $readOptionsType = ReadOptions::class;
  protected $readOptionsDataType = '';

  
  public function setAggregationQuery(AggregationQuery $aggregationQuery)
  {
    $this->aggregationQuery = $aggregationQuery;
  }
  
  public function getAggregationQuery()
  {
    return $this->aggregationQuery;
  }
  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setExplainOptions(ExplainOptions $explainOptions)
  {
    $this->explainOptions = $explainOptions;
  }
  
  public function getExplainOptions()
  {
    return $this->explainOptions;
  }
  
  public function setGqlQuery(GqlQuery $gqlQuery)
  {
    $this->gqlQuery = $gqlQuery;
  }
  
  public function getGqlQuery()
  {
    return $this->gqlQuery;
  }
  
  public function setPartitionId(PartitionId $partitionId)
  {
    $this->partitionId = $partitionId;
  }
  
  public function getPartitionId()
  {
    return $this->partitionId;
  }
  
  public function setReadOptions(ReadOptions $readOptions)
  {
    $this->readOptions = $readOptions;
  }
  
  public function getReadOptions()
  {
    return $this->readOptions;
  }
}


class_alias(RunAggregationQueryRequest::class, 'Google_Service_Datastore_RunAggregationQueryRequest');
