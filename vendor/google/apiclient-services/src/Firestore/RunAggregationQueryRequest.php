<?php


namespace Google\Service\Firestore;

class RunAggregationQueryRequest extends \Google\Model
{
  protected $explainOptionsType = ExplainOptions::class;
  protected $explainOptionsDataType = '';
  protected $newTransactionType = TransactionOptions::class;
  protected $newTransactionDataType = '';
  
  public $readTime;
  protected $structuredAggregationQueryType = StructuredAggregationQuery::class;
  protected $structuredAggregationQueryDataType = '';
  
  public $transaction;

  
  public function setExplainOptions(ExplainOptions $explainOptions)
  {
    $this->explainOptions = $explainOptions;
  }
  
  public function getExplainOptions()
  {
    return $this->explainOptions;
  }
  
  public function setNewTransaction(TransactionOptions $newTransaction)
  {
    $this->newTransaction = $newTransaction;
  }
  
  public function getNewTransaction()
  {
    return $this->newTransaction;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setStructuredAggregationQuery(StructuredAggregationQuery $structuredAggregationQuery)
  {
    $this->structuredAggregationQuery = $structuredAggregationQuery;
  }
  
  public function getStructuredAggregationQuery()
  {
    return $this->structuredAggregationQuery;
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


class_alias(RunAggregationQueryRequest::class, 'Google_Service_Firestore_RunAggregationQueryRequest');
