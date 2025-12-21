<?php


namespace Google\Service\Sheets;

class ChartHistogramRule extends \Google\Model
{
  
  public $intervalSize;
  
  public $maxValue;
  
  public $minValue;

  public function setIntervalSize($intervalSize)
  {
    $this->intervalSize = $intervalSize;
  }
  public function getIntervalSize()
  {
    return $this->intervalSize;
  }
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  public function getMinValue()
  {
    return $this->minValue;
  }
}


class_alias(ChartHistogramRule::class, 'Google_Service_Sheets_ChartHistogramRule');
