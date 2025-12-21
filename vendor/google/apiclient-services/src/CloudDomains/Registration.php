<?php


namespace Google\Service\CloudDomains;

class Registration extends \Google\Collection
{
  
  public const REGISTER_FAILURE_REASON_REGISTER_FAILURE_REASON_UNSPECIFIED = 'REGISTER_FAILURE_REASON_UNSPECIFIED';
  
  public const REGISTER_FAILURE_REASON_REGISTER_FAILURE_REASON_UNKNOWN = 'REGISTER_FAILURE_REASON_UNKNOWN';
  
  public const REGISTER_FAILURE_REASON_DOMAIN_NOT_AVAILABLE = 'DOMAIN_NOT_AVAILABLE';
  
  public const REGISTER_FAILURE_REASON_INVALID_CONTACTS = 'INVALID_CONTACTS';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_REGISTRATION_PENDING = 'REGISTRATION_PENDING';
  
  public const STATE_REGISTRATION_FAILED = 'REGISTRATION_FAILED';
  
  public const STATE_TRANSFER_PENDING = 'TRANSFER_PENDING';
  
  public const STATE_TRANSFER_FAILED = 'TRANSFER_FAILED';
  
  public const STATE_IMPORT_PENDING = 'IMPORT_PENDING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_EXPORTED = 'EXPORTED';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const TRANSFER_FAILURE_REASON_TRANSFER_FAILURE_REASON_UNSPECIFIED = 'TRANSFER_FAILURE_REASON_UNSPECIFIED';
  
  public const TRANSFER_FAILURE_REASON_TRANSFER_FAILURE_REASON_UNKNOWN = 'TRANSFER_FAILURE_REASON_UNKNOWN';
  
  public const TRANSFER_FAILURE_REASON_EMAIL_CONFIRMATION_FAILURE = 'EMAIL_CONFIRMATION_FAILURE';
  
  public const TRANSFER_FAILURE_REASON_DOMAIN_NOT_REGISTERED = 'DOMAIN_NOT_REGISTERED';
  
  public const TRANSFER_FAILURE_REASON_DOMAIN_HAS_TRANSFER_LOCK = 'DOMAIN_HAS_TRANSFER_LOCK';
  
  public const TRANSFER_FAILURE_REASON_INVALID_AUTHORIZATION_CODE = 'INVALID_AUTHORIZATION_CODE';
  
  public const TRANSFER_FAILURE_REASON_TRANSFER_CANCELLED = 'TRANSFER_CANCELLED';
  
  public const TRANSFER_FAILURE_REASON_TRANSFER_REJECTED = 'TRANSFER_REJECTED';
  
  public const TRANSFER_FAILURE_REASON_INVALID_REGISTRANT_EMAIL_ADDRESS = 'INVALID_REGISTRANT_EMAIL_ADDRESS';
  
  public const TRANSFER_FAILURE_REASON_DOMAIN_NOT_ELIGIBLE_FOR_TRANSFER = 'DOMAIN_NOT_ELIGIBLE_FOR_TRANSFER';
  
  public const TRANSFER_FAILURE_REASON_TRANSFER_ALREADY_PENDING = 'TRANSFER_ALREADY_PENDING';
  protected $collection_key = 'supportedPrivacy';
  protected $contactSettingsType = ContactSettings::class;
  protected $contactSettingsDataType = '';
  
  public $createTime;
  protected $dnsSettingsType = DnsSettings::class;
  protected $dnsSettingsDataType = '';
  
  public $domainName;
  
  public $domainProperties;
  
  public $expireTime;
  
  public $issues;
  
  public $labels;
  protected $managementSettingsType = ManagementSettings::class;
  protected $managementSettingsDataType = '';
  
  public $name;
  protected $pendingContactSettingsType = ContactSettings::class;
  protected $pendingContactSettingsDataType = '';
  
  public $registerFailureReason;
  
  public $state;
  
  public $supportedPrivacy;
  
  public $transferFailureReason;

  
  public function setContactSettings(ContactSettings $contactSettings)
  {
    $this->contactSettings = $contactSettings;
  }
  
  public function getContactSettings()
  {
    return $this->contactSettings;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDnsSettings(DnsSettings $dnsSettings)
  {
    $this->dnsSettings = $dnsSettings;
  }
  
  public function getDnsSettings()
  {
    return $this->dnsSettings;
  }
  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setDomainProperties($domainProperties)
  {
    $this->domainProperties = $domainProperties;
  }
  
  public function getDomainProperties()
  {
    return $this->domainProperties;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setManagementSettings(ManagementSettings $managementSettings)
  {
    $this->managementSettings = $managementSettings;
  }
  
  public function getManagementSettings()
  {
    return $this->managementSettings;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPendingContactSettings(ContactSettings $pendingContactSettings)
  {
    $this->pendingContactSettings = $pendingContactSettings;
  }
  
  public function getPendingContactSettings()
  {
    return $this->pendingContactSettings;
  }
  
  public function setRegisterFailureReason($registerFailureReason)
  {
    $this->registerFailureReason = $registerFailureReason;
  }
  
  public function getRegisterFailureReason()
  {
    return $this->registerFailureReason;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSupportedPrivacy($supportedPrivacy)
  {
    $this->supportedPrivacy = $supportedPrivacy;
  }
  
  public function getSupportedPrivacy()
  {
    return $this->supportedPrivacy;
  }
  
  public function setTransferFailureReason($transferFailureReason)
  {
    $this->transferFailureReason = $transferFailureReason;
  }
  
  public function getTransferFailureReason()
  {
    return $this->transferFailureReason;
  }
}


class_alias(Registration::class, 'Google_Service_CloudDomains_Registration');
