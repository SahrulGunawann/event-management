<?php


namespace Google\Service\Bigquery;

class TableConstraintsPrimaryKey extends \Google\Collection
{
  protected $collection_key = 'columns';
  
  public $columns;

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
}


class_alias(TableConstraintsPrimaryKey::class, 'Google_Service_Bigquery_TableConstraintsPrimaryKey');
