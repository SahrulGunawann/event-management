<?php


namespace Google\Service\ShoppingContent;

class TransitTable extends \Google\Collection
{
  protected $collection_key = 'transitTimeLabels';
  
  public $postalCodeGroupNames;
  protected $rowsType = TransitTableTransitTimeRow::class;
  protected $rowsDataType = 'array';
  
  public $transitTimeLabels;

  
  public function setPostalCodeGroupNames($postalCodeGroupNames)
  {
    $this->postalCodeGroupNames = $postalCodeGroupNames;
  }
  
  public function getPostalCodeGroupNames()
  {
    return $this->postalCodeGroupNames;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setTransitTimeLabels($transitTimeLabels)
  {
    $this->transitTimeLabels = $transitTimeLabels;
  }
  
  public function getTransitTimeLabels()
  {
    return $this->transitTimeLabels;
  }
}


class_alias(TransitTable::class, 'Google_Service_ShoppingContent_TransitTable');
