<?php


namespace Google\Service\Firestore;

class BatchGetDocumentsRequest extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $documents;
  protected $maskType = DocumentMask::class;
  protected $maskDataType = '';
  protected $newTransactionType = TransactionOptions::class;
  protected $newTransactionDataType = '';
  
  public $readTime;
  
  public $transaction;

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setMask(DocumentMask $mask)
  {
    $this->mask = $mask;
  }
  
  public function getMask()
  {
    return $this->mask;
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
  
  public function setTransaction($transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(BatchGetDocumentsRequest::class, 'Google_Service_Firestore_BatchGetDocumentsRequest');
