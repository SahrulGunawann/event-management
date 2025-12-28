<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1WorkloadComplianceStatus extends \Google\Model
{
  
  public $acknowledgedResourceViolationCount;
  
  public $acknowledgedViolationCount;
  
  public $activeResourceViolationCount;
  
  public $activeViolationCount;

  
  public function setAcknowledgedResourceViolationCount($acknowledgedResourceViolationCount)
  {
    $this->acknowledgedResourceViolationCount = $acknowledgedResourceViolationCount;
  }
  
  public function getAcknowledgedResourceViolationCount()
  {
    return $this->acknowledgedResourceViolationCount;
  }
  
  public function setAcknowledgedViolationCount($acknowledgedViolationCount)
  {
    $this->acknowledgedViolationCount = $acknowledgedViolationCount;
  }
  
  public function getAcknowledgedViolationCount()
  {
    return $this->acknowledgedViolationCount;
  }
  
  public function setActiveResourceViolationCount($activeResourceViolationCount)
  {
    $this->activeResourceViolationCount = $activeResourceViolationCount;
  }
  
  public function getActiveResourceViolationCount()
  {
    return $this->activeResourceViolationCount;
  }
  
  public function setActiveViolationCount($activeViolationCount)
  {
    $this->activeViolationCount = $activeViolationCount;
  }
  
  public function getActiveViolationCount()
  {
    return $this->activeViolationCount;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1WorkloadComplianceStatus::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1WorkloadComplianceStatus');
