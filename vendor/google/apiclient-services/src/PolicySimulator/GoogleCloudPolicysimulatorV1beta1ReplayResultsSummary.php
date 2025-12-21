<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1beta1ReplayResultsSummary extends \Google\Model
{
  
  public $differenceCount;
  
  public $errorCount;
  
  public $logCount;
  protected $newestDateType = GoogleTypeDate::class;
  protected $newestDateDataType = '';
  protected $oldestDateType = GoogleTypeDate::class;
  protected $oldestDateDataType = '';
  
  public $unchangedCount;

  
  public function setDifferenceCount($differenceCount)
  {
    $this->differenceCount = $differenceCount;
  }
  
  public function getDifferenceCount()
  {
    return $this->differenceCount;
  }
  
  public function setErrorCount($errorCount)
  {
    $this->errorCount = $errorCount;
  }
  
  public function getErrorCount()
  {
    return $this->errorCount;
  }
  
  public function setLogCount($logCount)
  {
    $this->logCount = $logCount;
  }
  
  public function getLogCount()
  {
    return $this->logCount;
  }
  
  public function setNewestDate(GoogleTypeDate $newestDate)
  {
    $this->newestDate = $newestDate;
  }
  
  public function getNewestDate()
  {
    return $this->newestDate;
  }
  
  public function setOldestDate(GoogleTypeDate $oldestDate)
  {
    $this->oldestDate = $oldestDate;
  }
  
  public function getOldestDate()
  {
    return $this->oldestDate;
  }
  
  public function setUnchangedCount($unchangedCount)
  {
    $this->unchangedCount = $unchangedCount;
  }
  
  public function getUnchangedCount()
  {
    return $this->unchangedCount;
  }
}


class_alias(GoogleCloudPolicysimulatorV1beta1ReplayResultsSummary::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1beta1ReplayResultsSummary');
