<?php


namespace Google\Service\CloudIAP;

class AccessSettings extends \Google\Collection
{
  protected $collection_key = 'identitySources';
  protected $allowedDomainsSettingsType = AllowedDomainsSettings::class;
  protected $allowedDomainsSettingsDataType = '';
  protected $corsSettingsType = CorsSettings::class;
  protected $corsSettingsDataType = '';
  protected $gcipSettingsType = GcipSettings::class;
  protected $gcipSettingsDataType = '';
  
  public $identitySources;
  protected $oauthSettingsType = OAuthSettings::class;
  protected $oauthSettingsDataType = '';
  protected $policyDelegationSettingsType = PolicyDelegationSettings::class;
  protected $policyDelegationSettingsDataType = '';
  protected $reauthSettingsType = ReauthSettings::class;
  protected $reauthSettingsDataType = '';
  protected $workforceIdentitySettingsType = WorkforceIdentitySettings::class;
  protected $workforceIdentitySettingsDataType = '';

  
  public function setAllowedDomainsSettings(AllowedDomainsSettings $allowedDomainsSettings)
  {
    $this->allowedDomainsSettings = $allowedDomainsSettings;
  }
  
  public function getAllowedDomainsSettings()
  {
    return $this->allowedDomainsSettings;
  }
  
  public function setCorsSettings(CorsSettings $corsSettings)
  {
    $this->corsSettings = $corsSettings;
  }
  
  public function getCorsSettings()
  {
    return $this->corsSettings;
  }
  
  public function setGcipSettings(GcipSettings $gcipSettings)
  {
    $this->gcipSettings = $gcipSettings;
  }
  
  public function getGcipSettings()
  {
    return $this->gcipSettings;
  }
  
  public function setIdentitySources($identitySources)
  {
    $this->identitySources = $identitySources;
  }
  
  public function getIdentitySources()
  {
    return $this->identitySources;
  }
  
  public function setOauthSettings(OAuthSettings $oauthSettings)
  {
    $this->oauthSettings = $oauthSettings;
  }
  
  public function getOauthSettings()
  {
    return $this->oauthSettings;
  }
  
  public function setPolicyDelegationSettings(PolicyDelegationSettings $policyDelegationSettings)
  {
    $this->policyDelegationSettings = $policyDelegationSettings;
  }
  
  public function getPolicyDelegationSettings()
  {
    return $this->policyDelegationSettings;
  }
  
  public function setReauthSettings(ReauthSettings $reauthSettings)
  {
    $this->reauthSettings = $reauthSettings;
  }
  
  public function getReauthSettings()
  {
    return $this->reauthSettings;
  }
  
  public function setWorkforceIdentitySettings(WorkforceIdentitySettings $workforceIdentitySettings)
  {
    $this->workforceIdentitySettings = $workforceIdentitySettings;
  }
  
  public function getWorkforceIdentitySettings()
  {
    return $this->workforceIdentitySettings;
  }
}


class_alias(AccessSettings::class, 'Google_Service_CloudIAP_AccessSettings');
