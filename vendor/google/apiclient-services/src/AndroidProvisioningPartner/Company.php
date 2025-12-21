<?php


namespace Google\Service\AndroidProvisioningPartner;

class Company extends \Google\Collection
{
  
  public const TERMS_STATUS_TERMS_STATUS_UNSPECIFIED = 'TERMS_STATUS_UNSPECIFIED';
  
  public const TERMS_STATUS_TERMS_STATUS_NOT_ACCEPTED = 'TERMS_STATUS_NOT_ACCEPTED';
  
  public const TERMS_STATUS_TERMS_STATUS_ACCEPTED = 'TERMS_STATUS_ACCEPTED';
  
  public const TERMS_STATUS_TERMS_STATUS_STALE = 'TERMS_STATUS_STALE';
  protected $collection_key = 'ownerEmails';
  
  public $adminEmails;
  
  public $companyId;
  
  public $companyName;
  protected $googleWorkspaceAccountType = GoogleWorkspaceAccount::class;
  protected $googleWorkspaceAccountDataType = '';
  
  public $languageCode;
  
  public $name;
  
  public $ownerEmails;
  
  public $skipWelcomeEmail;
  
  public $termsStatus;

  
  public function setAdminEmails($adminEmails)
  {
    $this->adminEmails = $adminEmails;
  }
  
  public function getAdminEmails()
  {
    return $this->adminEmails;
  }
  
  public function setCompanyId($companyId)
  {
    $this->companyId = $companyId;
  }
  
  public function getCompanyId()
  {
    return $this->companyId;
  }
  
  public function setCompanyName($companyName)
  {
    $this->companyName = $companyName;
  }
  
  public function getCompanyName()
  {
    return $this->companyName;
  }
  
  public function setGoogleWorkspaceAccount(GoogleWorkspaceAccount $googleWorkspaceAccount)
  {
    $this->googleWorkspaceAccount = $googleWorkspaceAccount;
  }
  
  public function getGoogleWorkspaceAccount()
  {
    return $this->googleWorkspaceAccount;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwnerEmails($ownerEmails)
  {
    $this->ownerEmails = $ownerEmails;
  }
  
  public function getOwnerEmails()
  {
    return $this->ownerEmails;
  }
  
  public function setSkipWelcomeEmail($skipWelcomeEmail)
  {
    $this->skipWelcomeEmail = $skipWelcomeEmail;
  }
  
  public function getSkipWelcomeEmail()
  {
    return $this->skipWelcomeEmail;
  }
  
  public function setTermsStatus($termsStatus)
  {
    $this->termsStatus = $termsStatus;
  }
  
  public function getTermsStatus()
  {
    return $this->termsStatus;
  }
}


class_alias(Company::class, 'Google_Service_AndroidProvisioningPartner_Company');
