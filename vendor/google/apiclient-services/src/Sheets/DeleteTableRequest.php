<?php


namespace Google\Service\Sheets;

class DeleteTableRequest extends \Google\Model
{
  
  public $tableId;

  
  public function setTableId($tableId)
  {
    $this->tableId = $tableId;
  }
  
  public function getTableId()
  {
    return $this->tableId;
  }
}


class_alias(DeleteTableRequest::class, 'Google_Service_Sheets_DeleteTableRequest');
