<?php


namespace Google\Service\Spanner;

class ExecuteBatchDmlRequest extends \Google\Collection
{
  protected $collection_key = 'statements';
  
  public $lastStatements;
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';
  
  public $seqno;
  protected $statementsType = Statement::class;
  protected $statementsDataType = 'array';
  protected $transactionType = TransactionSelector::class;
  protected $transactionDataType = '';

  
  public function setLastStatements($lastStatements)
  {
    $this->lastStatements = $lastStatements;
  }
  
  public function getLastStatements()
  {
    return $this->lastStatements;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
  
  public function setSeqno($seqno)
  {
    $this->seqno = $seqno;
  }
  
  public function getSeqno()
  {
    return $this->seqno;
  }
  
  public function setStatements($statements)
  {
    $this->statements = $statements;
  }
  
  public function getStatements()
  {
    return $this->statements;
  }
  
  public function setTransaction(TransactionSelector $transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(ExecuteBatchDmlRequest::class, 'Google_Service_Spanner_ExecuteBatchDmlRequest');
