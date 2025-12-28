<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelEnabledAppSettings extends \Google\Collection
{
  protected $collection_key = 'enabledApps';
  protected $enabledAppsType = GoogleAppsDriveLabelsV2LabelEnabledAppSettingsEnabledApp::class;
  protected $enabledAppsDataType = 'array';

  
  public function setEnabledApps($enabledApps)
  {
    $this->enabledApps = $enabledApps;
  }
  
  public function getEnabledApps()
  {
    return $this->enabledApps;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelEnabledAppSettings::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelEnabledAppSettings');
