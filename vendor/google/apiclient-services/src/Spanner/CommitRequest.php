<?php


namespace Google\Service\Spanner;

class CommitRequest extends \Google\Collection
{
  protected $collection_key = 'mutations';
  
  public $maxCommitDelay;
  protected $mutationsType = Mutation::class;
  protected $mutationsDataType = 'array';
  protected $precommitTokenType = MultiplexedSessionPrecommitToken::class;
  protected $precommitTokenDataType = '';
  protected $requestOptionsType = RequestOptions::class;
  protected $requestOptionsDataType = '';
  
  public $returnCommitStats;
  protected $singleUseTransactionType = TransactionOptions::class;
  protected $singleUseTransactionDataType = '';
  
  public $transactionId;

  
  public function setMaxCommitDelay($maxCommitDelay)
  {
    $this->maxCommitDelay = $maxCommitDelay;
  }
  
  public function getMaxCommitDelay()
  {
    return $this->maxCommitDelay;
  }
  
  public function setMutations($mutations)
  {
    $this->mutations = $mutations;
  }
  
  public function getMutations()
  {
    return $this->mutations;
  }
  
  public function setPrecommitToken(MultiplexedSessionPrecommitToken $precommitToken)
  {
    $this->precommitToken = $precommitToken;
  }
  
  public function getPrecommitToken()
  {
    return $this->precommitToken;
  }
  
  public function setRequestOptions(RequestOptions $requestOptions)
  {
    $this->requestOptions = $requestOptions;
  }
  
  public function getRequestOptions()
  {
    return $this->requestOptions;
  }
  
  public function setReturnCommitStats($returnCommitStats)
  {
    $this->returnCommitStats = $returnCommitStats;
  }
  
  public function getReturnCommitStats()
  {
    return $this->returnCommitStats;
  }
  
  public function setSingleUseTransaction(TransactionOptions $singleUseTransaction)
  {
    $this->singleUseTransaction = $singleUseTransaction;
  }
  
  public function getSingleUseTransaction()
  {
    return $this->singleUseTransaction;
  }
  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
}


class_alias(CommitRequest::class, 'Google_Service_Spanner_CommitRequest');
