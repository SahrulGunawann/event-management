<?php


namespace Google\Service\Adsense;

class Row extends \Google\Collection
{
  protected $collection_key = 'cells';
  protected $cellsType = Cell::class;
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


class_alias(Row::class, 'Google_Service_Adsense_Row');
