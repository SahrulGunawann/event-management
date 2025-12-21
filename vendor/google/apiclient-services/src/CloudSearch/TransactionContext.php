<?php


namespace Google\Service\CloudSearch;

class TransactionContext extends \Google\Model
{
  
  public $endingRecordId;
  
  public $startingRecordId;
  
  public $writeTimestampUs;

  
  public function setEndingRecordId($endingRecordId)
  {
    $this->endingRecordId = $endingRecordId;
  }
  
  public function getEndingRecordId()
  {
    return $this->endingRecordId;
  }
  
  public function setStartingRecordId($startingRecordId)
  {
    $this->startingRecordId = $startingRecordId;
  }
  
  public function getStartingRecordId()
  {
    return $this->startingRecordId;
  }
  
  public function setWriteTimestampUs($writeTimestampUs)
  {
    $this->writeTimestampUs = $writeTimestampUs;
  }
  
  public function getWriteTimestampUs()
  {
    return $this->writeTimestampUs;
  }
}


class_alias(TransactionContext::class, 'Google_Service_CloudSearch_TransactionContext');
