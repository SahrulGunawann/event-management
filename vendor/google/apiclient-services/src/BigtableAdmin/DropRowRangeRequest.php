<?php


namespace Google\Service\BigtableAdmin;

class DropRowRangeRequest extends \Google\Model
{
  
  public $deleteAllDataFromTable;
  
  public $rowKeyPrefix;

  
  public function setDeleteAllDataFromTable($deleteAllDataFromTable)
  {
    $this->deleteAllDataFromTable = $deleteAllDataFromTable;
  }
  
  public function getDeleteAllDataFromTable()
  {
    return $this->deleteAllDataFromTable;
  }
  
  public function setRowKeyPrefix($rowKeyPrefix)
  {
    $this->rowKeyPrefix = $rowKeyPrefix;
  }
  
  public function getRowKeyPrefix()
  {
    return $this->rowKeyPrefix;
  }
}


class_alias(DropRowRangeRequest::class, 'Google_Service_BigtableAdmin_DropRowRangeRequest');
