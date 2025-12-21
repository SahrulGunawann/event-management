<?php


namespace Google\Service\Appengine;

class ManagedCertificate extends \Google\Model
{
  public const STATUS_MANAGEMENT_STATUS_UNSPECIFIED = 'MANAGEMENT_STATUS_UNSPECIFIED';
  
  public const STATUS_OK = 'OK';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_FAILED_RETRYING_NOT_VISIBLE = 'FAILED_RETRYING_NOT_VISIBLE';
  
  public const STATUS_FAILED_PERMANENT = 'FAILED_PERMANENT';
  
  public const STATUS_FAILED_RETRYING_CAA_FORBIDDEN = 'FAILED_RETRYING_CAA_FORBIDDEN';
  
  public const STATUS_FAILED_RETRYING_CAA_CHECKING = 'FAILED_RETRYING_CAA_CHECKING';
  
  public $lastRenewalTime;
  
  public $status;

  
  public function setLastRenewalTime($lastRenewalTime)
  {
    $this->lastRenewalTime = $lastRenewalTime;
  }
  
  public function getLastRenewalTime()
  {
    return $this->lastRenewalTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ManagedCertificate::class, 'Google_Service_Appengine_ManagedCertificate');
