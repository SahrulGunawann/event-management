<?php


namespace Google\Service\Datastore;

class RunQueryResponse extends \Google\Model
{
  protected $batchType = QueryResultBatch::class;
  protected $batchDataType = '';
  protected $explainMetricsType = ExplainMetrics::class;
  protected $explainMetricsDataType = '';
  protected $queryType = Query::class;
  protected $queryDataType = '';
  
  public $transaction;

  
  public function setBatch(QueryResultBatch $batch)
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
  
  public function setQuery(Query $query)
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


class_alias(RunQueryResponse::class, 'Google_Service_Datastore_RunQueryResponse');
