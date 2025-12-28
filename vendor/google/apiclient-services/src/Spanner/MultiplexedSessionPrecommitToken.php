<?php


namespace Google\Service\Spanner;

class MultiplexedSessionPrecommitToken extends \Google\Model
{
  
  public $precommitToken;
  
  public $seqNum;

  
  public function setPrecommitToken($precommitToken)
  {
    $this->precommitToken = $precommitToken;
  }
  
  public function getPrecommitToken()
  {
    return $this->precommitToken;
  }
  
  public function setSeqNum($seqNum)
  {
    $this->seqNum = $seqNum;
  }
  
  public function getSeqNum()
  {
    return $this->seqNum;
  }
}


class_alias(MultiplexedSessionPrecommitToken::class, 'Google_Service_Spanner_MultiplexedSessionPrecommitToken');
