<?php


namespace Google\Service\Firestore;

class BatchGetDocumentsResponse extends \Google\Model
{
  protected $foundType = Document::class;
  protected $foundDataType = '';
  
  public $missing;
  
  public $readTime;
  
  public $transaction;

  
  public function setFound(Document $found)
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


class_alias(BatchGetDocumentsResponse::class, 'Google_Service_Firestore_BatchGetDocumentsResponse');
