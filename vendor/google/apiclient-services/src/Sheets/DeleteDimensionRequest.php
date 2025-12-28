<?php


namespace Google\Service\Sheets;

class DeleteDimensionRequest extends \Google\Model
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


class_alias(DeleteDimensionRequest::class, 'Google_Service_Sheets_DeleteDimensionRequest');
