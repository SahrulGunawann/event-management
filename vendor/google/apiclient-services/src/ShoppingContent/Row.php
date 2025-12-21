<?php


namespace Google\Service\ShoppingContent;

class Row extends \Google\Collection
{
  protected $collection_key = 'cells';
  protected $cellsType = Value::class;
  protected $cellsDataType = 'array';

  
  public function setCells($cells)
  {
    $this->cells = $cells;
  }
  
  public function getCells()
  {
    return $this->cells;
  }
}


class_alias(Row::class, 'Google_Service_ShoppingContent_Row');
