<?php


namespace Google\Service\WorkloadManager;

class SapValidationValidationDetail extends \Google\Model
{
  
  public const SAP_VALIDATION_TYPE_SAP_VALIDATION_TYPE_UNSPECIFIED = 'SAP_VALIDATION_TYPE_UNSPECIFIED';
  
  public const SAP_VALIDATION_TYPE_SYSTEM = 'SYSTEM';
  
  public const SAP_VALIDATION_TYPE_COROSYNC = 'COROSYNC';
  
  public const SAP_VALIDATION_TYPE_PACEMAKER = 'PACEMAKER';
  
  public const SAP_VALIDATION_TYPE_HANA = 'HANA';
  
  public const SAP_VALIDATION_TYPE_NETWEAVER = 'NETWEAVER';
  
  public const SAP_VALIDATION_TYPE_HANA_SECURITY = 'HANA_SECURITY';
  
  public const SAP_VALIDATION_TYPE_CUSTOM = 'CUSTOM';
  
  public $details;
  
  public $isPresent;
  
  public $sapValidationType;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setIsPresent($isPresent)
  {
    $this->isPresent = $isPresent;
  }
  
  public function getIsPresent()
  {
    return $this->isPresent;
  }
  
  public function setSapValidationType($sapValidationType)
  {
    $this->sapValidationType = $sapValidationType;
  }
  
  public function getSapValidationType()
  {
    return $this->sapValidationType;
  }
}


class_alias(SapValidationValidationDetail::class, 'Google_Service_WorkloadManager_SapValidationValidationDetail');
