<?php


namespace Google\Service\ToolResults;

class PerfSample extends \Google\Model
{
  protected $sampleTimeType = Timestamp::class;
  protected $sampleTimeDataType = '';
  
  public $value;

  
  public function setSampleTime(Timestamp $sampleTime)
  {
    $this->sampleTime = $sampleTime;
  }
  
  public function getSampleTime()
  {
    return $this->sampleTime;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(PerfSample::class, 'Google_Service_ToolResults_PerfSample');
