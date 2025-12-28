<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2LabelEnabledAppSettingsEnabledApp extends \Google\Model
{
  
  public const APP_APP_UNSPECIFIED = 'APP_UNSPECIFIED';
  
  public const APP_DRIVE = 'DRIVE';
  
  public const APP_GMAIL = 'GMAIL';
  
  public $app;

  
  public function setApp($app)
  {
    $this->app = $app;
  }
  
  public function getApp()
  {
    return $this->app;
  }
}


class_alias(GoogleAppsDriveLabelsV2LabelEnabledAppSettingsEnabledApp::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2LabelEnabledAppSettingsEnabledApp');
