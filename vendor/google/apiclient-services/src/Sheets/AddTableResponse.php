<?php


namespace Google\Service\Sheets;

class AddTableResponse extends \Google\Model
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


class_alias(AddTableResponse::class, 'Google_Service_Sheets_AddTableResponse');
