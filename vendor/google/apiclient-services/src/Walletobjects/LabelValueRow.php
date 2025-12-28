<?php


namespace Google\Service\Walletobjects;

class LabelValueRow extends \Google\Collection
{
  protected $collection_key = 'columns';
  protected $columnsType = LabelValue::class;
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


class_alias(LabelValueRow::class, 'Google_Service_Walletobjects_LabelValueRow');
