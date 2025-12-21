<?php


namespace Google\Service\Sheets;

class TrimWhitespaceRequest extends \Google\Model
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


class_alias(TrimWhitespaceRequest::class, 'Google_Service_Sheets_TrimWhitespaceRequest');
