<?php


namespace Google\Service\Sheets;

class UpdateTableRequest extends \Google\Model
{
  
  public $fields;
  protected $tableType = Table::class;
  protected $tableDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setTable(Table $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(UpdateTableRequest::class, 'Google_Service_Sheets_UpdateTableRequest');
