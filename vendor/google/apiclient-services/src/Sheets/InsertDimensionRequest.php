<?php


namespace Google\Service\Sheets;

class InsertDimensionRequest extends \Google\Model
{
  
  public $inheritFromBefore;
  protected $rangeType = DimensionRange::class;
  protected $rangeDataType = '';

  
  public function setInheritFromBefore($inheritFromBefore)
  {
    $this->inheritFromBefore = $inheritFromBefore;
  }
  
  public function getInheritFromBefore()
  {
    return $this->inheritFromBefore;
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


class_alias(InsertDimensionRequest::class, 'Google_Service_Sheets_InsertDimensionRequest');
