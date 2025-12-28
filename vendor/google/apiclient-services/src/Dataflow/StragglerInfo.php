<?php


namespace Google\Service\Dataflow;

class StragglerInfo extends \Google\Model
{
  protected $causesType = StragglerDebuggingInfo::class;
  protected $causesDataType = 'map';
  
  public $startTime;

  
  public function setCauses($causes)
  {
    $this->causes = $causes;
  }
  
  public function getCauses()
  {
    return $this->causes;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(StragglerInfo::class, 'Google_Service_Dataflow_StragglerInfo');
