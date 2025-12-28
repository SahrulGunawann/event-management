<?php


namespace Google\Service\Spanner;

class Transaction extends \Google\Model
{
  
  public $id;
  protected $precommitTokenType = MultiplexedSessionPrecommitToken::class;
  protected $precommitTokenDataType = '';
  
  public $readTimestamp;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPrecommitToken(MultiplexedSessionPrecommitToken $precommitToken)
  {
    $this->precommitToken = $precommitToken;
  }
  
  public function getPrecommitToken()
  {
    return $this->precommitToken;
  }
  
  public function setReadTimestamp($readTimestamp)
  {
    $this->readTimestamp = $readTimestamp;
  }
  
  public function getReadTimestamp()
  {
    return $this->readTimestamp;
  }
}


class_alias(Transaction::class, 'Google_Service_Spanner_Transaction');
