<?php


namespace Google\Service\AndroidEnterprise;

class ManagedConfigurationsSettingsListResponse extends \Google\Collection
{
  protected $collection_key = 'managedConfigurationsSettings';
  protected $managedConfigurationsSettingsType = ManagedConfigurationsSettings::class;
  protected $managedConfigurationsSettingsDataType = 'array';

  
  public function setManagedConfigurationsSettings($managedConfigurationsSettings)
  {
    $this->managedConfigurationsSettings = $managedConfigurationsSettings;
  }
  
  public function getManagedConfigurationsSettings()
  {
    return $this->managedConfigurationsSettings;
  }
}


class_alias(ManagedConfigurationsSettingsListResponse::class, 'Google_Service_AndroidEnterprise_ManagedConfigurationsSettingsListResponse');
