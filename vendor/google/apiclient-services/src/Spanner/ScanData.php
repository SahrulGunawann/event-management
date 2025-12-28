<?php


namespace Google\Service\Spanner;

class ScanData extends \Google\Model
{
  protected $dataType = VisualizationData::class;
  protected $dataDataType = '';
  
  public $endTime;
  
  public $startTime;

  
  public function setData(VisualizationData $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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


class_alias(ScanData::class, 'Google_Service_Spanner_ScanData');
