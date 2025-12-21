<?php


namespace Google\Service\AndroidManagement;

class PersonalUsagePolicies extends \Google\Collection
{
  
  public const BLUETOOTH_SHARING_BLUETOOTH_SHARING_UNSPECIFIED = 'BLUETOOTH_SHARING_UNSPECIFIED';
  
  public const BLUETOOTH_SHARING_BLUETOOTH_SHARING_ALLOWED = 'BLUETOOTH_SHARING_ALLOWED';
  
  public const BLUETOOTH_SHARING_BLUETOOTH_SHARING_DISALLOWED = 'BLUETOOTH_SHARING_DISALLOWED';
  
  public const PERSONAL_PLAY_STORE_MODE_PLAY_STORE_MODE_UNSPECIFIED = 'PLAY_STORE_MODE_UNSPECIFIED';
  
  public const PERSONAL_PLAY_STORE_MODE_BLACKLIST = 'BLACKLIST';
  
  public const PERSONAL_PLAY_STORE_MODE_BLOCKLIST = 'BLOCKLIST';
  
  public const PERSONAL_PLAY_STORE_MODE_ALLOWLIST = 'ALLOWLIST';
  
  public const PRIVATE_SPACE_POLICY_PRIVATE_SPACE_POLICY_UNSPECIFIED = 'PRIVATE_SPACE_POLICY_UNSPECIFIED';
  
  public const PRIVATE_SPACE_POLICY_PRIVATE_SPACE_ALLOWED = 'PRIVATE_SPACE_ALLOWED';
  
  public const PRIVATE_SPACE_POLICY_PRIVATE_SPACE_DISALLOWED = 'PRIVATE_SPACE_DISALLOWED';
  protected $collection_key = 'personalApplications';
  
  public $accountTypesWithManagementDisabled;
  
  public $bluetoothSharing;
  
  public $cameraDisabled;
  
  public $maxDaysWithWorkOff;
  protected $personalApplicationsType = PersonalApplicationPolicy::class;
  protected $personalApplicationsDataType = 'array';
  
  public $personalPlayStoreMode;
  
  public $privateSpacePolicy;
  
  public $screenCaptureDisabled;

  
  public function setAccountTypesWithManagementDisabled($accountTypesWithManagementDisabled)
  {
    $this->accountTypesWithManagementDisabled = $accountTypesWithManagementDisabled;
  }
  
  public function getAccountTypesWithManagementDisabled()
  {
    return $this->accountTypesWithManagementDisabled;
  }
  
  public function setBluetoothSharing($bluetoothSharing)
  {
    $this->bluetoothSharing = $bluetoothSharing;
  }
  
  public function getBluetoothSharing()
  {
    return $this->bluetoothSharing;
  }
  
  public function setCameraDisabled($cameraDisabled)
  {
    $this->cameraDisabled = $cameraDisabled;
  }
  
  public function getCameraDisabled()
  {
    return $this->cameraDisabled;
  }
  
  public function setMaxDaysWithWorkOff($maxDaysWithWorkOff)
  {
    $this->maxDaysWithWorkOff = $maxDaysWithWorkOff;
  }
  
  public function getMaxDaysWithWorkOff()
  {
    return $this->maxDaysWithWorkOff;
  }
  
  public function setPersonalApplications($personalApplications)
  {
    $this->personalApplications = $personalApplications;
  }
  
  public function getPersonalApplications()
  {
    return $this->personalApplications;
  }
  
  public function setPersonalPlayStoreMode($personalPlayStoreMode)
  {
    $this->personalPlayStoreMode = $personalPlayStoreMode;
  }
  
  public function getPersonalPlayStoreMode()
  {
    return $this->personalPlayStoreMode;
  }
  
  public function setPrivateSpacePolicy($privateSpacePolicy)
  {
    $this->privateSpacePolicy = $privateSpacePolicy;
  }
  
  public function getPrivateSpacePolicy()
  {
    return $this->privateSpacePolicy;
  }
  
  public function setScreenCaptureDisabled($screenCaptureDisabled)
  {
    $this->screenCaptureDisabled = $screenCaptureDisabled;
  }
  
  public function getScreenCaptureDisabled()
  {
    return $this->screenCaptureDisabled;
  }
}


class_alias(PersonalUsagePolicies::class, 'Google_Service_AndroidManagement_PersonalUsagePolicies');
