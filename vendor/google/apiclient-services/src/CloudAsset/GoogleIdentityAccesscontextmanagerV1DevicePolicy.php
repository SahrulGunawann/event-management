<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1DevicePolicy extends \Google\Collection
{
  protected $collection_key = 'osConstraints';
  
  public $allowedDeviceManagementLevels;
  
  public $allowedEncryptionStatuses;
  protected $osConstraintsType = GoogleIdentityAccesscontextmanagerV1OsConstraint::class;
  protected $osConstraintsDataType = 'array';
  
  public $requireAdminApproval;
  
  public $requireCorpOwned;
  
  public $requireScreenlock;

  
  public function setAllowedDeviceManagementLevels($allowedDeviceManagementLevels)
  {
    $this->allowedDeviceManagementLevels = $allowedDeviceManagementLevels;
  }
  
  public function getAllowedDeviceManagementLevels()
  {
    return $this->allowedDeviceManagementLevels;
  }
  
  public function setAllowedEncryptionStatuses($allowedEncryptionStatuses)
  {
    $this->allowedEncryptionStatuses = $allowedEncryptionStatuses;
  }
  
  public function getAllowedEncryptionStatuses()
  {
    return $this->allowedEncryptionStatuses;
  }
  
  public function setOsConstraints($osConstraints)
  {
    $this->osConstraints = $osConstraints;
  }
  
  public function getOsConstraints()
  {
    return $this->osConstraints;
  }
  
  public function setRequireAdminApproval($requireAdminApproval)
  {
    $this->requireAdminApproval = $requireAdminApproval;
  }
  
  public function getRequireAdminApproval()
  {
    return $this->requireAdminApproval;
  }
  
  public function setRequireCorpOwned($requireCorpOwned)
  {
    $this->requireCorpOwned = $requireCorpOwned;
  }
  
  public function getRequireCorpOwned()
  {
    return $this->requireCorpOwned;
  }
  
  public function setRequireScreenlock($requireScreenlock)
  {
    $this->requireScreenlock = $requireScreenlock;
  }
  
  public function getRequireScreenlock()
  {
    return $this->requireScreenlock;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1DevicePolicy::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1DevicePolicy');
