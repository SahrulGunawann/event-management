<?php


namespace Google\Service\DoubleClickBidManager;

class RunQueryRequest extends \Google\Model
{
  protected $dataRangeType = DataRange::class;
  protected $dataRangeDataType = '';

  
  public function setDataRange(DataRange $dataRange)
  {
    $this->dataRange = $dataRange;
  }
  
  public function getDataRange()
  {
    return $this->dataRange;
  }
}


class_alias(RunQueryRequest::class, 'Google_Service_DoubleClickBidManager_RunQueryRequest');
