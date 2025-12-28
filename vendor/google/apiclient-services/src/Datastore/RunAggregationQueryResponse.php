<?php


namespace Google\Service\Datastore;

class RunAggregationQueryResponse extends \Google\Model
{
  protected $batchType = AggregationResultBatch::class;
  protected $batchDataType = '';
  protected $explainMetricsType = ExplainMetrics::class;
  protected $explainMetricsDataType = '';
  protected $queryType = AggregationQuery::class;
  protected $queryDataType = '';
  
  public $transaction;

  
  public function setBatch(AggregationResultBatch $batch)
  {
    $this->batch = $batch;
  }
  
  public function getBatch()
  {
    return $this->batch;
  }
  
  public function setExplainMetrics(ExplainMetrics $explainMetrics)
  {
    $this->explainMetrics = $explainMetrics;
  }
  
  public function getExplainMetrics()
  {
    return $this->explainMetrics;
  }
  
  public function setQuery(AggregationQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setTransaction($transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(RunAggregationQueryResponse::class, 'Google_Service_Datastore_RunAggregationQueryResponse');
