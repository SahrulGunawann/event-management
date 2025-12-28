<?php


namespace Google\Service\Bigquery;

class StandardSqlTableType extends \Google\Collection
{
  protected $collection_key = 'columns';
  protected $columnsType = StandardSqlField::class;
  protected $columnsDataType = 'array';

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
}


class_alias(StandardSqlTableType::class, 'Google_Service_Bigquery_StandardSqlTableType');
