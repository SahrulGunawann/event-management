<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSRow extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $columnIds;
  
  public $values;

  
  public function setColumnIds($columnIds)
  {
    $this->columnIds = $columnIds;
  }
  
  public function getColumnIds()
  {
    return $this->columnIds;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(XPSRow::class, 'Google_Service_CloudNaturalLanguage_XPSRow');
