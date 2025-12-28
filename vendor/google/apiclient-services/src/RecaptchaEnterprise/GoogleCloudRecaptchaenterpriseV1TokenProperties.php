<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1TokenProperties extends \Google\Model
{
  
  public const INVALID_REASON_INVALID_REASON_UNSPECIFIED = 'INVALID_REASON_UNSPECIFIED';
  
  public const INVALID_REASON_UNKNOWN_INVALID_REASON = 'UNKNOWN_INVALID_REASON';
  
  public const INVALID_REASON_MALFORMED = 'MALFORMED';
  
  public const INVALID_REASON_EXPIRED = 'EXPIRED';
  
  public const INVALID_REASON_DUPE = 'DUPE';
  
  public const INVALID_REASON_MISSING = 'MISSING';
  
  public const INVALID_REASON_BROWSER_ERROR = 'BROWSER_ERROR';
  
  public const INVALID_REASON_UNEXPECTED_ACTION = 'UNEXPECTED_ACTION';
  
  public $action;
  
  public $androidPackageName;
  
  public $createTime;
  
  public $hostname;
  
  public $invalidReason;
  
  public $iosBundleId;
  
  public $valid;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setAndroidPackageName($androidPackageName)
  {
    $this->androidPackageName = $androidPackageName;
  }
  
  public function getAndroidPackageName()
  {
    return $this->androidPackageName;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setInvalidReason($invalidReason)
  {
    $this->invalidReason = $invalidReason;
  }
  
  public function getInvalidReason()
  {
    return $this->invalidReason;
  }
  
  public function setIosBundleId($iosBundleId)
  {
    $this->iosBundleId = $iosBundleId;
  }
  
  public function getIosBundleId()
  {
    return $this->iosBundleId;
  }
  
  public function setValid($valid)
  {
    $this->valid = $valid;
  }
  
  public function getValid()
  {
    return $this->valid;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1TokenProperties::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1TokenProperties');
