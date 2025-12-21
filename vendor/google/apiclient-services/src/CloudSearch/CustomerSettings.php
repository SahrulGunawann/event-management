<?php


namespace Google\Service\CloudSearch;

class CustomerSettings extends \Google\Model
{
  protected $auditLoggingSettingsType = AuditLoggingSettings::class;
  protected $auditLoggingSettingsDataType = '';
  protected $vpcSettingsType = VPCSettings::class;
  protected $vpcSettingsDataType = '';

  
  public function setAuditLoggingSettings(AuditLoggingSettings $auditLoggingSettings)
  {
    $this->auditLoggingSettings = $auditLoggingSettings;
  }
  
  public function getAuditLoggingSettings()
  {
    return $this->auditLoggingSettings;
  }
  
  public function setVpcSettings(VPCSettings $vpcSettings)
  {
    $this->vpcSettings = $vpcSettings;
  }
  
  public function getVpcSettings()
  {
    return $this->vpcSettings;
  }
}


class_alias(CustomerSettings::class, 'Google_Service_CloudSearch_CustomerSettings');
