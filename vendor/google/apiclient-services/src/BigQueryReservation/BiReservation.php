<?php


namespace Google\Service\BigQueryReservation;

class BiReservation extends \Google\Collection
{
  protected $collection_key = 'preferredTables';
  
  public $name;
  protected $preferredTablesType = TableReference::class;
  protected $preferredTablesDataType = 'array';
  
  public $size;
  
  public $updateTime;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreferredTables($preferredTables)
  {
    $this->preferredTables = $preferredTables;
  }
  
  public function getPreferredTables()
  {
    return $this->preferredTables;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(BiReservation::class, 'Google_Service_BigQueryReservation_BiReservation');
