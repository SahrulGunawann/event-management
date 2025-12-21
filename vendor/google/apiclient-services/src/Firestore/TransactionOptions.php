<?php


namespace Google\Service\Firestore;

class TransactionOptions extends \Google\Model
{
  protected $readOnlyType = FirestoreReadOnly::class;
  protected $readOnlyDataType = '';
  protected $readWriteType = ReadWrite::class;
  protected $readWriteDataType = '';

  
  public function setReadOnly(FirestoreReadOnly $readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
  
  public function setReadWrite(ReadWrite $readWrite)
  {
    $this->readWrite = $readWrite;
  }
  
  public function getReadWrite()
  {
    return $this->readWrite;
  }
}


class_alias(TransactionOptions::class, 'Google_Service_Firestore_TransactionOptions');
