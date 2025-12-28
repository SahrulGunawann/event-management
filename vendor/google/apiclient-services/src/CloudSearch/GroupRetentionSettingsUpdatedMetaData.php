<?php


namespace Google\Service\CloudSearch;

class GroupRetentionSettingsUpdatedMetaData extends \Google\Model
{
  protected $initiatorType = UserId::class;
  protected $initiatorDataType = '';
  protected $retentionSettingsType = AppsDynamiteSharedRetentionSettings::class;
  protected $retentionSettingsDataType = '';

  
  public function setInitiator(UserId $initiator)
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


class_alias(GroupRetentionSettingsUpdatedMetaData::class, 'Google_Service_CloudSearch_GroupRetentionSettingsUpdatedMetaData');
