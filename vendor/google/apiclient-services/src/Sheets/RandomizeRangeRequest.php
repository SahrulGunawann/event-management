<?php


namespace Google\Service\Sheets;

class RandomizeRangeRequest extends \Google\Model
{
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';

  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(RandomizeRangeRequest::class, 'Google_Service_Sheets_RandomizeRangeRequest');
