<?php


namespace Google\Service\Sheets;

class DimensionGroup extends \Google\Model
{
  
  public $collapsed;
  
  public $depth;
  protected $rangeType = DimensionRange::class;
  protected $rangeDataType = '';

  
  public function setCollapsed($collapsed)
  {
    $this->collapsed = $collapsed;
  }
  
  public function getCollapsed()
  {
    return $this->collapsed;
  }
  
  public function setDepth($depth)
  {
    $this->depth = $depth;
  }
  
  public function getDepth()
  {
    return $this->depth;
  }
  
  public function setRange(DimensionRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DimensionGroup::class, 'Google_Service_Sheets_DimensionGroup');
