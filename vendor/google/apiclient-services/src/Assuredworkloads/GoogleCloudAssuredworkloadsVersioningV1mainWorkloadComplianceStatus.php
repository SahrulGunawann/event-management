<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsVersioningV1mainWorkloadComplianceStatus extends \Google\Model
{
  
  public $acknowledgedViolationCount;
  
  public $activeViolationCount;

  
  public function setAcknowledgedViolationCount($acknowledgedViolationCount)
  {
    $this->acknowledgedViolationCount = $acknowledgedViolationCount;
  }
  
  public function getAcknowledgedViolationCount()
  {
    return $this->acknowledgedViolationCount;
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


class_alias(GoogleCloudAssuredworkloadsVersioningV1mainWorkloadComplianceStatus::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsVersioningV1mainWorkloadComplianceStatus');
