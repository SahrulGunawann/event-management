<?php


namespace Google\Service\Sheets;

class DataSourceParameter extends \Google\Model
{
  
  public $name;
  
  public $namedRangeId;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamedRangeId($namedRangeId)
  {
    $this->namedRangeId = $namedRangeId;
  }
  
  public function getNamedRangeId()
  {
    return $this->namedRangeId;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DataSourceParameter::class, 'Google_Service_Sheets_DataSourceParameter');
