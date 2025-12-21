<?php


namespace Google\Service\ShoppingContent;

class TransitTableTransitTimeRow extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = TransitTableTransitTimeRowTransitTimeValue::class;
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


class_alias(TransitTableTransitTimeRow::class, 'Google_Service_ShoppingContent_TransitTableTransitTimeRow');
