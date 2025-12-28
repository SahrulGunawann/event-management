<?php


namespace Google\Service\Sheets;

class AutoFillRequest extends \Google\Model
{
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $sourceAndDestinationType = SourceAndDestination::class;
  protected $sourceAndDestinationDataType = '';
  
  public $useAlternateSeries;

  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setSourceAndDestination(SourceAndDestination $sourceAndDestination)
  {
    $this->sourceAndDestination = $sourceAndDestination;
  }
  
  public function getSourceAndDestination()
  {
    return $this->sourceAndDestination;
  }
  
  public function setUseAlternateSeries($useAlternateSeries)
  {
    $this->useAlternateSeries = $useAlternateSeries;
  }
  
  public function getUseAlternateSeries()
  {
    return $this->useAlternateSeries;
  }
}


class_alias(AutoFillRequest::class, 'Google_Service_Sheets_AutoFillRequest');
