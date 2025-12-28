<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2UpdateLabelEnabledAppSettingsRequest extends \Google\Model
{
  
  public const VIEW_LABEL_VIEW_BASIC = 'LABEL_VIEW_BASIC';
  
  public const VIEW_LABEL_VIEW_FULL = 'LABEL_VIEW_FULL';
  protected $enabledAppSettingsType = GoogleAppsDriveLabelsV2LabelEnabledAppSettings::class;
  protected $enabledAppSettingsDataType = '';
  
  public $languageCode;
  
  public $useAdminAccess;
  
  public $view;

  
  public function setEnabledAppSettings(GoogleAppsDriveLabelsV2LabelEnabledAppSettings $enabledAppSettings)
  {
    $this->enabledAppSettings = $enabledAppSettings;
  }
  
  public function getEnabledAppSettings()
  {
    return $this->enabledAppSettings;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setUseAdminAccess($useAdminAccess)
  {
    $this->useAdminAccess = $useAdminAccess;
  }
  
  public function getUseAdminAccess()
  {
    return $this->useAdminAccess;
  }
  
  public function setView($view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(GoogleAppsDriveLabelsV2UpdateLabelEnabledAppSettingsRequest::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2UpdateLabelEnabledAppSettingsRequest');
