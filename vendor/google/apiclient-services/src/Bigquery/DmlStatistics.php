<?php


namespace Google\Service\Bigquery;

class DmlStatistics extends \Google\Model
{
  
  public $deletedRowCount;
  
  public $insertedRowCount;
  
  public $updatedRowCount;

  
  public function setDeletedRowCount($deletedRowCount)
  {
    $this->deletedRowCount = $deletedRowCount;
  }
  
  public function getDeletedRowCount()
  {
    return $this->deletedRowCount;
  }
  
  public function setInsertedRowCount($insertedRowCount)
  {
    $this->insertedRowCount = $insertedRowCount;
  }
  
  public function getInsertedRowCount()
  {
    return $this->insertedRowCount;
  }
  
  public function setUpdatedRowCount($updatedRowCount)
  {
    $this->updatedRowCount = $updatedRowCount;
  }
  
  public function getUpdatedRowCount()
  {
    return $this->updatedRowCount;
  }
}


class_alias(DmlStatistics::class, 'Google_Service_Bigquery_DmlStatistics');
