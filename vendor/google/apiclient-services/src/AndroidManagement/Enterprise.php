<?php


namespace Google\Service\AndroidManagement;

class Enterprise extends \Google\Collection
{
  
  public const ENTERPRISE_TYPE_ENTERPRISE_TYPE_UNSPECIFIED = 'ENTERPRISE_TYPE_UNSPECIFIED';
  
  public const ENTERPRISE_TYPE_MANAGED_GOOGLE_DOMAIN = 'MANAGED_GOOGLE_DOMAIN';
  
  public const ENTERPRISE_TYPE_MANAGED_GOOGLE_PLAY_ACCOUNTS_ENTERPRISE = 'MANAGED_GOOGLE_PLAY_ACCOUNTS_ENTERPRISE';
  
  public const MANAGED_GOOGLE_DOMAIN_TYPE_MANAGED_GOOGLE_DOMAIN_TYPE_UNSPECIFIED = 'MANAGED_GOOGLE_DOMAIN_TYPE_UNSPECIFIED';
  
  public const MANAGED_GOOGLE_DOMAIN_TYPE_TYPE_TEAM = 'TYPE_TEAM';
  
  public const MANAGED_GOOGLE_DOMAIN_TYPE_TYPE_DOMAIN = 'TYPE_DOMAIN';
  
  public const MANAGED_GOOGLE_PLAY_ACCOUNTS_ENTERPRISE_TYPE_MANAGED_GOOGLE_PLAY_ACCOUNTS_ENTERPRISE_TYPE_UNSPECIFIED = 'MANAGED_GOOGLE_PLAY_ACCOUNTS_ENTERPRISE_TYPE_UNSPECIFIED';
  
  public const MANAGED_GOOGLE_PLAY_ACCOUNTS_ENTERPRISE_TYPE_CUSTOMER_MANAGED = 'CUSTOMER_MANAGED';
  
  public const MANAGED_GOOGLE_PLAY_ACCOUNTS_ENTERPRISE_TYPE_EMM_MANAGED = 'EMM_MANAGED';
  protected $collection_key = 'termsAndConditions';
  
  public $appAutoApprovalEnabled;
  protected $contactInfoType = ContactInfo::class;
  protected $contactInfoDataType = '';
  
  public $enabledNotificationTypes;
  
  public $enterpriseDisplayName;
  
  public $enterpriseType;
  protected $googleAuthenticationSettingsType = GoogleAuthenticationSettings::class;
  protected $googleAuthenticationSettingsDataType = '';
  protected $logoType = ExternalData::class;
  protected $logoDataType = '';
  
  public $managedGoogleDomainType;
  
  public $managedGooglePlayAccountsEnterpriseType;
  
  public $name;
  
  public $primaryColor;
  
  public $pubsubTopic;
  protected $signinDetailsType = SigninDetail::class;
  protected $signinDetailsDataType = 'array';
  protected $termsAndConditionsType = TermsAndConditions::class;
  protected $termsAndConditionsDataType = 'array';

  
  public function setAppAutoApprovalEnabled($appAutoApprovalEnabled)
  {
    $this->appAutoApprovalEnabled = $appAutoApprovalEnabled;
  }
  
  public function getAppAutoApprovalEnabled()
  {
    return $this->appAutoApprovalEnabled;
  }
  
  public function setContactInfo(ContactInfo $contactInfo)
  {
    $this->contactInfo = $contactInfo;
  }
  
  public function getContactInfo()
  {
    return $this->contactInfo;
  }
  
  public function setEnabledNotificationTypes($enabledNotificationTypes)
  {
    $this->enabledNotificationTypes = $enabledNotificationTypes;
  }
  
  public function getEnabledNotificationTypes()
  {
    return $this->enabledNotificationTypes;
  }
  
  public function setEnterpriseDisplayName($enterpriseDisplayName)
  {
    $this->enterpriseDisplayName = $enterpriseDisplayName;
  }
  
  public function getEnterpriseDisplayName()
  {
    return $this->enterpriseDisplayName;
  }
  
  public function setEnterpriseType($enterpriseType)
  {
    $this->enterpriseType = $enterpriseType;
  }
  
  public function getEnterpriseType()
  {
    return $this->enterpriseType;
  }
  
  public function setGoogleAuthenticationSettings(GoogleAuthenticationSettings $googleAuthenticationSettings)
  {
    $this->googleAuthenticationSettings = $googleAuthenticationSettings;
  }
  
  public function getGoogleAuthenticationSettings()
  {
    return $this->googleAuthenticationSettings;
  }
  
  public function setLogo(ExternalData $logo)
  {
    $this->logo = $logo;
  }
  
  public function getLogo()
  {
    return $this->logo;
  }
  
  public function setManagedGoogleDomainType($managedGoogleDomainType)
  {
    $this->managedGoogleDomainType = $managedGoogleDomainType;
  }
  
  public function getManagedGoogleDomainType()
  {
    return $this->managedGoogleDomainType;
  }
  
  public function setManagedGooglePlayAccountsEnterpriseType($managedGooglePlayAccountsEnterpriseType)
  {
    $this->managedGooglePlayAccountsEnterpriseType = $managedGooglePlayAccountsEnterpriseType;
  }
  
  public function getManagedGooglePlayAccountsEnterpriseType()
  {
    return $this->managedGooglePlayAccountsEnterpriseType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryColor($primaryColor)
  {
    $this->primaryColor = $primaryColor;
  }
  
  public function getPrimaryColor()
  {
    return $this->primaryColor;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setSigninDetails($signinDetails)
  {
    $this->signinDetails = $signinDetails;
  }
  
  public function getSigninDetails()
  {
    return $this->signinDetails;
  }
  
  public function setTermsAndConditions($termsAndConditions)
  {
    $this->termsAndConditions = $termsAndConditions;
  }
  
  public function getTermsAndConditions()
  {
    return $this->termsAndConditions;
  }
}


class_alias(Enterprise::class, 'Google_Service_AndroidManagement_Enterprise');
