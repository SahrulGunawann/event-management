<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaAuthConfig extends \Google\Collection
{
  
  public const CREDENTIAL_TYPE_CREDENTIAL_TYPE_UNSPECIFIED = 'CREDENTIAL_TYPE_UNSPECIFIED';
  
  public const CREDENTIAL_TYPE_USERNAME_AND_PASSWORD = 'USERNAME_AND_PASSWORD';
  
  public const CREDENTIAL_TYPE_API_KEY = 'API_KEY';
  
  public const CREDENTIAL_TYPE_OAUTH2_AUTHORIZATION_CODE = 'OAUTH2_AUTHORIZATION_CODE';
  
  public const CREDENTIAL_TYPE_OAUTH2_IMPLICIT = 'OAUTH2_IMPLICIT';
  
  public const CREDENTIAL_TYPE_OAUTH2_CLIENT_CREDENTIALS = 'OAUTH2_CLIENT_CREDENTIALS';
  
  public const CREDENTIAL_TYPE_OAUTH2_RESOURCE_OWNER_CREDENTIALS = 'OAUTH2_RESOURCE_OWNER_CREDENTIALS';
  
  public const CREDENTIAL_TYPE_JWT = 'JWT';
  
  public const CREDENTIAL_TYPE_AUTH_TOKEN = 'AUTH_TOKEN';
  
  public const CREDENTIAL_TYPE_SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';
  
  public const CREDENTIAL_TYPE_CLIENT_CERTIFICATE_ONLY = 'CLIENT_CERTIFICATE_ONLY';
  
  public const CREDENTIAL_TYPE_OIDC_TOKEN = 'OIDC_TOKEN';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_VALID = 'VALID';
  
  public const STATE_INVALID = 'INVALID';
  
  public const STATE_SOFT_DELETED = 'SOFT_DELETED';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const STATE_UNAUTHORIZED = 'UNAUTHORIZED';
  
  public const STATE_UNSUPPORTED = 'UNSUPPORTED';
  
  public const VISIBILITY_AUTH_CONFIG_VISIBILITY_UNSPECIFIED = 'AUTH_CONFIG_VISIBILITY_UNSPECIFIED';
  
  public const VISIBILITY_PRIVATE = 'PRIVATE';
  
  public const VISIBILITY_CLIENT_VISIBLE = 'CLIENT_VISIBLE';
  protected $collection_key = 'expiryNotificationDuration';
  
  public $certificateId;
  
  public $createTime;
  
  public $creatorEmail;
  
  public $credentialType;
  protected $decryptedCredentialType = GoogleCloudIntegrationsV1alphaCredential::class;
  protected $decryptedCredentialDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $encryptedCredential;
  
  public $expiryNotificationDuration;
  
  public $lastModifierEmail;
  
  public $name;
  
  public $overrideValidTime;
  
  public $reason;
  
  public $state;
  
  public $updateTime;
  
  public $validTime;
  
  public $visibility;

  
  public function setCertificateId($certificateId)
  {
    $this->certificateId = $certificateId;
  }
  
  public function getCertificateId()
  {
    return $this->certificateId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorEmail($creatorEmail)
  {
    $this->creatorEmail = $creatorEmail;
  }
  
  public function getCreatorEmail()
  {
    return $this->creatorEmail;
  }
  
  public function setCredentialType($credentialType)
  {
    $this->credentialType = $credentialType;
  }
  
  public function getCredentialType()
  {
    return $this->credentialType;
  }
  
  public function setDecryptedCredential(GoogleCloudIntegrationsV1alphaCredential $decryptedCredential)
  {
    $this->decryptedCredential = $decryptedCredential;
  }
  
  public function getDecryptedCredential()
  {
    return $this->decryptedCredential;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEncryptedCredential($encryptedCredential)
  {
    $this->encryptedCredential = $encryptedCredential;
  }
  
  public function getEncryptedCredential()
  {
    return $this->encryptedCredential;
  }
  
  public function setExpiryNotificationDuration($expiryNotificationDuration)
  {
    $this->expiryNotificationDuration = $expiryNotificationDuration;
  }
  
  public function getExpiryNotificationDuration()
  {
    return $this->expiryNotificationDuration;
  }
  
  public function setLastModifierEmail($lastModifierEmail)
  {
    $this->lastModifierEmail = $lastModifierEmail;
  }
  
  public function getLastModifierEmail()
  {
    return $this->lastModifierEmail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOverrideValidTime($overrideValidTime)
  {
    $this->overrideValidTime = $overrideValidTime;
  }
  
  public function getOverrideValidTime()
  {
    return $this->overrideValidTime;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setValidTime($validTime)
  {
    $this->validTime = $validTime;
  }
  
  public function getValidTime()
  {
    return $this->validTime;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaAuthConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaAuthConfig');
