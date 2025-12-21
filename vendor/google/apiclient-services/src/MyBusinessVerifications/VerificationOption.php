<?php


namespace Google\Service\MyBusinessVerifications;

class VerificationOption extends \Google\Model
{
  
  public const VERIFICATION_METHOD_VERIFICATION_METHOD_UNSPECIFIED = 'VERIFICATION_METHOD_UNSPECIFIED';
  
  public const VERIFICATION_METHOD_ADDRESS = 'ADDRESS';
  
  public const VERIFICATION_METHOD_EMAIL = 'EMAIL';
  
  public const VERIFICATION_METHOD_PHONE_CALL = 'PHONE_CALL';
  
  public const VERIFICATION_METHOD_SMS = 'SMS';
  
  public const VERIFICATION_METHOD_AUTO = 'AUTO';
  
  public const VERIFICATION_METHOD_VETTED_PARTNER = 'VETTED_PARTNER';
  
  public const VERIFICATION_METHOD_TRUSTED_PARTNER = 'TRUSTED_PARTNER';
  protected $addressDataType = AddressVerificationData::class;
  protected $addressDataDataType = '';
  
  public $announcement;
  protected $emailDataType = EmailVerificationData::class;
  protected $emailDataDataType = '';
  
  public $phoneNumber;
  
  public $verificationMethod;

  
  public function setAddressData(AddressVerificationData $addressData)
  {
    $this->addressData = $addressData;
  }
  
  public function getAddressData()
  {
    return $this->addressData;
  }
  
  public function setAnnouncement($announcement)
  {
    $this->announcement = $announcement;
  }
  
  public function getAnnouncement()
  {
    return $this->announcement;
  }
  
  public function setEmailData(EmailVerificationData $emailData)
  {
    $this->emailData = $emailData;
  }
  
  public function getEmailData()
  {
    return $this->emailData;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setVerificationMethod($verificationMethod)
  {
    $this->verificationMethod = $verificationMethod;
  }
  
  public function getVerificationMethod()
  {
    return $this->verificationMethod;
  }
}


class_alias(VerificationOption::class, 'Google_Service_MyBusinessVerifications_VerificationOption');
