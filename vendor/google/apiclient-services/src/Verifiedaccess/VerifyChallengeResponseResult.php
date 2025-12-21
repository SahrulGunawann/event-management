<?php


namespace Google\Service\Verifiedaccess;

class VerifyChallengeResponseResult extends \Google\Model
{
  
  public const KEY_TRUST_LEVEL_KEY_TRUST_LEVEL_UNSPECIFIED = 'KEY_TRUST_LEVEL_UNSPECIFIED';
  
  public const KEY_TRUST_LEVEL_CHROME_OS_VERIFIED_MODE = 'CHROME_OS_VERIFIED_MODE';
  
  public const KEY_TRUST_LEVEL_CHROME_OS_DEVELOPER_MODE = 'CHROME_OS_DEVELOPER_MODE';
  
  public const KEY_TRUST_LEVEL_CHROME_BROWSER_HW_KEY = 'CHROME_BROWSER_HW_KEY';
  
  public const KEY_TRUST_LEVEL_CHROME_BROWSER_OS_KEY = 'CHROME_BROWSER_OS_KEY';
  
  public const KEY_TRUST_LEVEL_CHROME_BROWSER_NO_KEY = 'CHROME_BROWSER_NO_KEY';
  
  public const PROFILE_KEY_TRUST_LEVEL_KEY_TRUST_LEVEL_UNSPECIFIED = 'KEY_TRUST_LEVEL_UNSPECIFIED';
  
  public const PROFILE_KEY_TRUST_LEVEL_CHROME_OS_VERIFIED_MODE = 'CHROME_OS_VERIFIED_MODE';
  
  public const PROFILE_KEY_TRUST_LEVEL_CHROME_OS_DEVELOPER_MODE = 'CHROME_OS_DEVELOPER_MODE';
  
  public const PROFILE_KEY_TRUST_LEVEL_CHROME_BROWSER_HW_KEY = 'CHROME_BROWSER_HW_KEY';
  
  public const PROFILE_KEY_TRUST_LEVEL_CHROME_BROWSER_OS_KEY = 'CHROME_BROWSER_OS_KEY';
  
  public const PROFILE_KEY_TRUST_LEVEL_CHROME_BROWSER_NO_KEY = 'CHROME_BROWSER_NO_KEY';
  
  public $attestedDeviceId;
  
  public $customerId;
  
  public $deviceEnrollmentId;
  
  public $devicePermanentId;
  
  public $deviceSignal;
  protected $deviceSignalsType = DeviceSignals::class;
  protected $deviceSignalsDataType = '';
  
  public $keyTrustLevel;
  
  public $profileCustomerId;
  
  public $profileKeyTrustLevel;
  
  public $profilePermanentId;
  
  public $signedPublicKeyAndChallenge;
  
  public $virtualDeviceId;
  
  public $virtualProfileId;

  
  public function setAttestedDeviceId($attestedDeviceId)
  {
    $this->attestedDeviceId = $attestedDeviceId;
  }
  
  public function getAttestedDeviceId()
  {
    return $this->attestedDeviceId;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
  
  public function setDeviceEnrollmentId($deviceEnrollmentId)
  {
    $this->deviceEnrollmentId = $deviceEnrollmentId;
  }
  
  public function getDeviceEnrollmentId()
  {
    return $this->deviceEnrollmentId;
  }
  
  public function setDevicePermanentId($devicePermanentId)
  {
    $this->devicePermanentId = $devicePermanentId;
  }
  
  public function getDevicePermanentId()
  {
    return $this->devicePermanentId;
  }
  
  public function setDeviceSignal($deviceSignal)
  {
    $this->deviceSignal = $deviceSignal;
  }
  
  public function getDeviceSignal()
  {
    return $this->deviceSignal;
  }
  
  public function setDeviceSignals(DeviceSignals $deviceSignals)
  {
    $this->deviceSignals = $deviceSignals;
  }
  
  public function getDeviceSignals()
  {
    return $this->deviceSignals;
  }
  
  public function setKeyTrustLevel($keyTrustLevel)
  {
    $this->keyTrustLevel = $keyTrustLevel;
  }
  
  public function getKeyTrustLevel()
  {
    return $this->keyTrustLevel;
  }
  
  public function setProfileCustomerId($profileCustomerId)
  {
    $this->profileCustomerId = $profileCustomerId;
  }
  
  public function getProfileCustomerId()
  {
    return $this->profileCustomerId;
  }
  
  public function setProfileKeyTrustLevel($profileKeyTrustLevel)
  {
    $this->profileKeyTrustLevel = $profileKeyTrustLevel;
  }
  
  public function getProfileKeyTrustLevel()
  {
    return $this->profileKeyTrustLevel;
  }
  
  public function setProfilePermanentId($profilePermanentId)
  {
    $this->profilePermanentId = $profilePermanentId;
  }
  
  public function getProfilePermanentId()
  {
    return $this->profilePermanentId;
  }
  
  public function setSignedPublicKeyAndChallenge($signedPublicKeyAndChallenge)
  {
    $this->signedPublicKeyAndChallenge = $signedPublicKeyAndChallenge;
  }
  
  public function getSignedPublicKeyAndChallenge()
  {
    return $this->signedPublicKeyAndChallenge;
  }
  
  public function setVirtualDeviceId($virtualDeviceId)
  {
    $this->virtualDeviceId = $virtualDeviceId;
  }
  
  public function getVirtualDeviceId()
  {
    return $this->virtualDeviceId;
  }
  
  public function setVirtualProfileId($virtualProfileId)
  {
    $this->virtualProfileId = $virtualProfileId;
  }
  
  public function getVirtualProfileId()
  {
    return $this->virtualProfileId;
  }
}


class_alias(VerifyChallengeResponseResult::class, 'Google_Service_Verifiedaccess_VerifyChallengeResponseResult');
