<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteGroupRetentionSettingsUpdatedMetaData extends \Google\Model
{
  protected $initiatorType = AppsDynamiteUserId::class;
  protected $initiatorDataType = '';
  protected $retentionSettingsType = AppsDynamiteSharedRetentionSettings::class;
  protected $retentionSettingsDataType = '';

  
  public function setInitiator(AppsDynamiteUserId $initiator)
  {
    $this->initiator = $initiator;
  }
  
  public function getInitiator()
  {
    return $this->initiator;
  }
  
  public function setRetentionSettings(AppsDynamiteSharedRetentionSettings $retentionSettings)
  {
    $this->retentionSettings = $retentionSettings;
  }
  
  public function getRetentionSettings()
  {
    return $this->retentionSettings;
  }
}


class_alias(AppsDynamiteGroupRetentionSettingsUpdatedMetaData::class, 'Google_Service_CloudSearch_AppsDynamiteGroupRetentionSettingsUpdatedMetaData');
