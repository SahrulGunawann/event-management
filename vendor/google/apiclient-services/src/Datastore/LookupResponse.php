<?php


namespace Google\Service\Datastore;

class LookupResponse extends \Google\Collection
{
  protected $collection_key = 'missing';
  protected $deferredType = Key::class;
  protected $deferredDataType = 'array';
  protected $foundType = EntityResult::class;
  protected $foundDataType = 'array';
  protected $missingType = EntityResult::class;
  protected $missingDataType = 'array';
  
  public $readTime;
  
  public $transaction;

  
  public function setDeferred($deferred)
  {
    $this->deferred = $deferred;
  }
  
  public function getDeferred()
  {
    return $this->deferred;
  }
  
  public function setFound($found)
  {
    $this->found = $found;
  }
  
  public function getFound()
  {
    return $this->found;
  }
  
  public function setMissing($missing)
  {
    $this->missing = $missing;
  }
  
  public function getMissing()
  {
    return $this->missing;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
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


class_alias(LookupResponse::class, 'Google_Service_Datastore_LookupResponse');
