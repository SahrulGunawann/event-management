<?php


namespace Google\Service\Integrations;

class EnterpriseCrmCardsRow extends \Google\Collection
{
  protected $collection_key = 'cells';
  protected $cellsType = EnterpriseCrmCardsCellValue::class;
  protected $cellsDataType = 'array';
  public $cells;

  
  public function setCells($cells)
  {
    $this->cells = $cells;
  }
  
  public function getCells()
  {
    return $this->cells;
  }
}


class_alias(EnterpriseCrmCardsRow::class, 'Google_Service_Integrations_EnterpriseCrmCardsRow');
