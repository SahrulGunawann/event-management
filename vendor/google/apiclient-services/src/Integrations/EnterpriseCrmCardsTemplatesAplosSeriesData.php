<?php


namespace Google\Service\Integrations;

class EnterpriseCrmCardsTemplatesAplosSeriesData extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $rowsType = EnterpriseCrmCardsTemplatesAplosSeriesDataRow::class;
  protected $rowsDataType = 'array';
  public $rows;

  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(EnterpriseCrmCardsTemplatesAplosSeriesData::class, 'Google_Service_Integrations_EnterpriseCrmCardsTemplatesAplosSeriesData');
