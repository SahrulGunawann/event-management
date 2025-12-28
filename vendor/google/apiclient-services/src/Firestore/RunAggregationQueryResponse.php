<?php


namespace Google\Service\Firestore;

class RunAggregationQueryResponse extends \Google\Model
{
  protected $explainMetricsType = ExplainMetrics::class;
  protected $explainMetricsDataType = '';
  
  public $readTime;
  protected $resultType = AggregationResult::class;
  protected $resultDataType = '';
  
  public $transaction;

  
  public function setExplainMetrics(ExplainMetrics $explainMetrics)
  {
    $this->explainMetrics = $explainMetrics;
  }
  
  public function getExplainMetrics()
  {
    return $this->explainMetrics;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setResult(AggregationResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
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


class_alias(RunAggregationQueryResponse::class, 'Google_Service_Firestore_RunAggregationQueryResponse');
