<?php


namespace Google\Service\AndroidEnterprise;

class InstallFailureEvent extends \Google\Model
{
  
  public const FAILURE_REASON_unknown = 'unknown';
  
  public const FAILURE_REASON_timeout = 'timeout';
  
  public $deviceId;
  
  public $failureDetails;
  
  public $failureReason;
  
  public $productId;
  
  public $userId;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setFailureDetails($failureDetails)
  {
    $this->failureDetails = $failureDetails;
  }
  
  public function getFailureDetails()
  {
    return $this->failureDetails;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(InstallFailureEvent::class, 'Google_Service_AndroidEnterprise_InstallFailureEvent');
