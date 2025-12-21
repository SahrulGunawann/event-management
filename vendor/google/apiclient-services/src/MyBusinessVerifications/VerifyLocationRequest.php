<?php


namespace Google\Service\MyBusinessVerifications;

class VerifyLocationRequest extends \Google\Model
{
  
  public const METHOD_VERIFICATION_METHOD_UNSPECIFIED = 'VERIFICATION_METHOD_UNSPECIFIED';
  
  public const METHOD_ADDRESS = 'ADDRESS';
  
  public const METHOD_EMAIL = 'EMAIL';
  
  public const METHOD_PHONE_CALL = 'PHONE_CALL';
  
  public const METHOD_SMS = 'SMS';
  
  public const METHOD_AUTO = 'AUTO';
  
  public const METHOD_VETTED_PARTNER = 'VETTED_PARTNER';
  
  public const METHOD_TRUSTED_PARTNER = 'TRUSTED_PARTNER';
  protected $contextType = ServiceBusinessContext::class;
  protected $contextDataType = '';
  
  public $emailAddress;
  
  public $languageCode;
  
  public $mailerContact;
  
  public $method;
  
  public $phoneNumber;
  protected $tokenType = VerificationToken::class;
  protected $tokenDataType = '';
  
  public $trustedPartnerToken;

  
  public function setContext(ServiceBusinessContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMailerContact($mailerContact)
  {
    $this->mailerContact = $mailerContact;
  }
  
  public function getMailerContact()
  {
    return $this->mailerContact;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setToken(VerificationToken $token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTrustedPartnerToken($trustedPartnerToken)
  {
    $this->trustedPartnerToken = $trustedPartnerToken;
  }
  
  public function getTrustedPartnerToken()
  {
    return $this->trustedPartnerToken;
  }
}


class_alias(VerifyLocationRequest::class, 'Google_Service_MyBusinessVerifications_VerifyLocationRequest');
