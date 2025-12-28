<?php


namespace Google\Service\TrafficDirectorService;

class DoubleMatcher extends \Google\Model
{
  
  public $exact;
  protected $rangeType = DoubleRange::class;
  protected $rangeDataType = '';

  public function setExact($exact)
  {
    $this->exact = $exact;
  }
  public function getExact()
  {
    return $this->exact;
  }
  
  public function setRange(DoubleRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DoubleMatcher::class, 'Google_Service_TrafficDirectorService_DoubleMatcher');
