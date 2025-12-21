<?php


namespace Google\Service\Sheets;

class RowData extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = CellData::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(RowData::class, 'Google_Service_Sheets_RowData');
