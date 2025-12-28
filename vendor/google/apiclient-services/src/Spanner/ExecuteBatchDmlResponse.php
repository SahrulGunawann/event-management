<?php


namespace Google\Service\Spanner;

class ExecuteBatchDmlResponse extends \Google\Collection
{
  protected $collection_key = 'resultSets';
  protected $precommitTokenType = MultiplexedSessionPrecommitToken::class;
  protected $precommitTokenDataType = '';
  protected $resultSetsType = ResultSet::class;
  protected $resultSetsDataType = 'array';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setPrecommitToken(MultiplexedSessionPrecommitToken $precommitToken)
  {
    $this->precommitToken = $precommitToken;
  }
  
  public function getPrecommitToken()
  {
    return $this->precommitToken;
  }
  
  public function setResultSets($resultSets)
  {
    $this->resultSets = $resultSets;
  }
  
  public function getResultSets()
  {
    return $this->resultSets;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ExecuteBatchDmlResponse::class, 'Google_Service_Spanner_ExecuteBatchDmlResponse');
