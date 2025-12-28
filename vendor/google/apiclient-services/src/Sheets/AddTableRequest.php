<?php


namespace Google\Service\Sheets;

class AddTableRequest extends \Google\Model
{
  protected $tableType = Table::class;
  protected $tableDataType = '';

  
  public function setTable(Table $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(AddTableRequest::class, 'Google_Service_Sheets_AddTableRequest');
