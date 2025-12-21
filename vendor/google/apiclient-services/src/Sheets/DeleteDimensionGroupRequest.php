<?php


namespace Google\Service\Sheets;

class DeleteDimensionGroupRequest extends \Google\Model
{
  protected $rangeType = DimensionRange::class;
  protected $rangeDataType = '';

  
  public function setRange(DimensionRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DeleteDimensionGroupRequest::class, 'Google_Service_Sheets_DeleteDimensionGroupRequest');
