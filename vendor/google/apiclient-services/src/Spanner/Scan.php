<?php


namespace Google\Service\Spanner;

class Scan extends \Google\Model
{
  
  public $details;
  
  public $endTime;
  
  public $name;
  protected $scanDataType = ScanData::class;
  protected $scanDataDataType = '';
  
  public $startTime;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScanData(ScanData $scanData)
  {
    $this->scanData = $scanData;
  }
  
  public function getScanData()
  {
    return $this->scanData;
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


class_alias(Scan::class, 'Google_Service_Spanner_Scan');
