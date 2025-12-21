<?php


namespace Google\Service\Datastore;

class TransactionOptions extends \Google\Model
{
  protected $readOnlyType = DatastoreReadOnly::class;
  protected $readOnlyDataType = '';
  protected $readWriteType = ReadWrite::class;
  protected $readWriteDataType = '';

  
  public function setReadOnly(DatastoreReadOnly $readOnly)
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


class_alias(TransactionOptions::class, 'Google_Service_Datastore_TransactionOptions');
