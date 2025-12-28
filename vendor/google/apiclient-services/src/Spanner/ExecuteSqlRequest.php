<?php


namespace Google\Service\Spanner;

class ExecuteSqlRequest extends \Google\Model
{
  
  public const QUERY_MODE_NORMAL = 'NORMAL';
  
  public const QUERY_MODE_PLAN = 'PLAN';
  
  public const QUERY_MODE_PROFILE = 'PROFILE';
  
  public const QUERY_MODE_WITH_STATS = 'WITH_STATS';
  
  public const QUERY_MODE_WITH_PLAN_AND_STATS = 'WITH_PLAN_AND_STATS';
  
  public $dataBoostEnabled;
  protected $directedReadOptionsType = DirectedReadOptions::class;
  protected $directedReadOptionsDataType = '';
  
  public $lastStatement;
  protected $paramTypesType = Type::class;
  protected $paramTypesDataType = 'map';
  
  public $params;
  
  public $partitionToken;
  
  public $queryMode;
  protected $queryOptionsType = QueryOptions::class;
  protected $queryOptionsDataType = '';
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';
  
  public $resumeToken;
  
  public $seqno;
  
  public $sql;
  protected $transactionType = TransactionSelector::class;
  protected $transactionDataType = '';

  
  public function setDataBoostEnabled($dataBoostEnabled)
  {
    $this->dataBoostEnabled = $dataBoostEnabled;
  }
  
  public function getDataBoostEnabled()
  {
    return $this->dataBoostEnabled;
  }
  
  public function setDirectedReadOptions(DirectedReadOptions $directedReadOptions)
  {
    $this->directedReadOptions = $directedReadOptions;
  }
  
  public function getDirectedReadOptions()
  {
    return $this->directedReadOptions;
  }
  
  public function setLastStatement($lastStatement)
  {
    $this->lastStatement = $lastStatement;
  }
  
  public function getLastStatement()
  {
    return $this->lastStatement;
  }
  
  public function setParamTypes($paramTypes)
  {
    $this->paramTypes = $paramTypes;
  }
  
  public function getParamTypes()
  {
    return $this->paramTypes;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPartitionToken($partitionToken)
  {
    $this->partitionToken = $partitionToken;
  }
  
  public function getPartitionToken()
  {
    return $this->partitionToken;
  }
  
  public function setQueryMode($queryMode)
  {
    $this->queryMode = $queryMode;
  }
  
  public function getQueryMode()
  {
    return $this->queryMode;
  }
  
  public function setQueryOptions(QueryOptions $queryOptions)
  {
    $this->queryOptions = $queryOptions;
  }
  
  public function getQueryOptions()
  {
    return $this->queryOptions;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
  
  public function setResumeToken($resumeToken)
  {
    $this->resumeToken = $resumeToken;
  }
  
  public function getResumeToken()
  {
    return $this->resumeToken;
  }
  
  public function setSeqno($seqno)
  {
    $this->seqno = $seqno;
  }
  
  public function getSeqno()
  {
    return $this->seqno;
  }
  
  public function setSql($sql)
  {
    $this->sql = $sql;
  }
  
  public function getSql()
  {
    return $this->sql;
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


class_alias(ExecuteSqlRequest::class, 'Google_Service_Spanner_ExecuteSqlRequest');
