<?php


namespace Google\Service\CloudRedis;

class FailoverInstanceRequest extends \Google\Model
{
  
  public const DATA_PROTECTION_MODE_DATA_PROTECTION_MODE_UNSPECIFIED = 'DATA_PROTECTION_MODE_UNSPECIFIED';
  
  public const DATA_PROTECTION_MODE_LIMITED_DATA_LOSS = 'LIMITED_DATA_LOSS';
  
  public const DATA_PROTECTION_MODE_FORCE_DATA_LOSS = 'FORCE_DATA_LOSS';
  
  public $dataProtectionMode;

  
  public function setDataProtectionMode($dataProtectionMode)
  {
    $this->dataProtectionMode = $dataProtectionMode;
  }
  
  public function getDataProtectionMode()
  {
    return $this->dataProtectionMode;
  }
}


class_alias(FailoverInstanceRequest::class, 'Google_Service_CloudRedis_FailoverInstanceRequest');
