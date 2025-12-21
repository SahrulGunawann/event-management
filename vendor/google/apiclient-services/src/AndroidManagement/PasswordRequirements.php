<?php


namespace Google\Service\AndroidManagement;

class PasswordRequirements extends \Google\Model
{
  
  public const PASSWORD_QUALITY_PASSWORD_QUALITY_UNSPECIFIED = 'PASSWORD_QUALITY_UNSPECIFIED';
  
  public const PASSWORD_QUALITY_BIOMETRIC_WEAK = 'BIOMETRIC_WEAK';
  
  public const PASSWORD_QUALITY_SOMETHING = 'SOMETHING';
  
  public const PASSWORD_QUALITY_NUMERIC = 'NUMERIC';
  
  public const PASSWORD_QUALITY_NUMERIC_COMPLEX = 'NUMERIC_COMPLEX';
  
  public const PASSWORD_QUALITY_ALPHABETIC = 'ALPHABETIC';
  
  public const PASSWORD_QUALITY_ALPHANUMERIC = 'ALPHANUMERIC';
  
  public const PASSWORD_QUALITY_COMPLEX = 'COMPLEX';
  
  public const PASSWORD_QUALITY_COMPLEXITY_LOW = 'COMPLEXITY_LOW';
  
  public const PASSWORD_QUALITY_COMPLEXITY_MEDIUM = 'COMPLEXITY_MEDIUM';
  
  public const PASSWORD_QUALITY_COMPLEXITY_HIGH = 'COMPLEXITY_HIGH';
  
  public const PASSWORD_SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const PASSWORD_SCOPE_SCOPE_DEVICE = 'SCOPE_DEVICE';
  
  public const PASSWORD_SCOPE_SCOPE_PROFILE = 'SCOPE_PROFILE';
  
  public const REQUIRE_PASSWORD_UNLOCK_REQUIRE_PASSWORD_UNLOCK_UNSPECIFIED = 'REQUIRE_PASSWORD_UNLOCK_UNSPECIFIED';
  
  public const REQUIRE_PASSWORD_UNLOCK_USE_DEFAULT_DEVICE_TIMEOUT = 'USE_DEFAULT_DEVICE_TIMEOUT';
  
  public const REQUIRE_PASSWORD_UNLOCK_REQUIRE_EVERY_DAY = 'REQUIRE_EVERY_DAY';
  
  public const UNIFIED_LOCK_SETTINGS_UNIFIED_LOCK_SETTINGS_UNSPECIFIED = 'UNIFIED_LOCK_SETTINGS_UNSPECIFIED';
  
  public const UNIFIED_LOCK_SETTINGS_ALLOW_UNIFIED_WORK_AND_PERSONAL_LOCK = 'ALLOW_UNIFIED_WORK_AND_PERSONAL_LOCK';
  
  public const UNIFIED_LOCK_SETTINGS_REQUIRE_SEPARATE_WORK_LOCK = 'REQUIRE_SEPARATE_WORK_LOCK';
  
  public $maximumFailedPasswordsForWipe;
  
  public $passwordExpirationTimeout;
  
  public $passwordHistoryLength;
  
  public $passwordMinimumLength;
  
  public $passwordMinimumLetters;
  
  public $passwordMinimumLowerCase;
  
  public $passwordMinimumNonLetter;
  
  public $passwordMinimumNumeric;
  
  public $passwordMinimumSymbols;
  
  public $passwordMinimumUpperCase;
  
  public $passwordQuality;
  
  public $passwordScope;
  
  public $requirePasswordUnlock;
  
  public $unifiedLockSettings;

  
  public function setMaximumFailedPasswordsForWipe($maximumFailedPasswordsForWipe)
  {
    $this->maximumFailedPasswordsForWipe = $maximumFailedPasswordsForWipe;
  }
  
  public function getMaximumFailedPasswordsForWipe()
  {
    return $this->maximumFailedPasswordsForWipe;
  }
  
  public function setPasswordExpirationTimeout($passwordExpirationTimeout)
  {
    $this->passwordExpirationTimeout = $passwordExpirationTimeout;
  }
  
  public function getPasswordExpirationTimeout()
  {
    return $this->passwordExpirationTimeout;
  }
  
  public function setPasswordHistoryLength($passwordHistoryLength)
  {
    $this->passwordHistoryLength = $passwordHistoryLength;
  }
  
  public function getPasswordHistoryLength()
  {
    return $this->passwordHistoryLength;
  }
  
  public function setPasswordMinimumLength($passwordMinimumLength)
  {
    $this->passwordMinimumLength = $passwordMinimumLength;
  }
  
  public function getPasswordMinimumLength()
  {
    return $this->passwordMinimumLength;
  }
  
  public function setPasswordMinimumLetters($passwordMinimumLetters)
  {
    $this->passwordMinimumLetters = $passwordMinimumLetters;
  }
  
  public function getPasswordMinimumLetters()
  {
    return $this->passwordMinimumLetters;
  }
  
  public function setPasswordMinimumLowerCase($passwordMinimumLowerCase)
  {
    $this->passwordMinimumLowerCase = $passwordMinimumLowerCase;
  }
  
  public function getPasswordMinimumLowerCase()
  {
    return $this->passwordMinimumLowerCase;
  }
  
  public function setPasswordMinimumNonLetter($passwordMinimumNonLetter)
  {
    $this->passwordMinimumNonLetter = $passwordMinimumNonLetter;
  }
  
  public function getPasswordMinimumNonLetter()
  {
    return $this->passwordMinimumNonLetter;
  }
  
  public function setPasswordMinimumNumeric($passwordMinimumNumeric)
  {
    $this->passwordMinimumNumeric = $passwordMinimumNumeric;
  }
  
  public function getPasswordMinimumNumeric()
  {
    return $this->passwordMinimumNumeric;
  }
  
  public function setPasswordMinimumSymbols($passwordMinimumSymbols)
  {
    $this->passwordMinimumSymbols = $passwordMinimumSymbols;
  }
  
  public function getPasswordMinimumSymbols()
  {
    return $this->passwordMinimumSymbols;
  }
  
  public function setPasswordMinimumUpperCase($passwordMinimumUpperCase)
  {
    $this->passwordMinimumUpperCase = $passwordMinimumUpperCase;
  }
  
  public function getPasswordMinimumUpperCase()
  {
    return $this->passwordMinimumUpperCase;
  }
  
  public function setPasswordQuality($passwordQuality)
  {
    $this->passwordQuality = $passwordQuality;
  }
  
  public function getPasswordQuality()
  {
    return $this->passwordQuality;
  }
  
  public function setPasswordScope($passwordScope)
  {
    $this->passwordScope = $passwordScope;
  }
  
  public function getPasswordScope()
  {
    return $this->passwordScope;
  }
  
  public function setRequirePasswordUnlock($requirePasswordUnlock)
  {
    $this->requirePasswordUnlock = $requirePasswordUnlock;
  }
  
  public function getRequirePasswordUnlock()
  {
    return $this->requirePasswordUnlock;
  }
  
  public function setUnifiedLockSettings($unifiedLockSettings)
  {
    $this->unifiedLockSettings = $unifiedLockSettings;
  }
  
  public function getUnifiedLockSettings()
  {
    return $this->unifiedLockSettings;
  }
}


class_alias(PasswordRequirements::class, 'Google_Service_AndroidManagement_PasswordRequirements');
