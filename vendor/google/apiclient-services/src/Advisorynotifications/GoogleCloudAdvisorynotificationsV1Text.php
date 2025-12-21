<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1Text extends \Google\Model
{
  
  public const LOCALIZATION_STATE_LOCALIZATION_STATE_UNSPECIFIED = 'LOCALIZATION_STATE_UNSPECIFIED';
  
  public const LOCALIZATION_STATE_LOCALIZATION_STATE_NOT_APPLICABLE = 'LOCALIZATION_STATE_NOT_APPLICABLE';
  
  public const LOCALIZATION_STATE_LOCALIZATION_STATE_PENDING = 'LOCALIZATION_STATE_PENDING';
  
  public const LOCALIZATION_STATE_LOCALIZATION_STATE_COMPLETED = 'LOCALIZATION_STATE_COMPLETED';
  
  public $enText;
  
  public $localizationState;
  
  public $localizedText;

  
  public function setEnText($enText)
  {
    $this->enText = $enText;
  }
  
  public function getEnText()
  {
    return $this->enText;
  }
  
  public function setLocalizationState($localizationState)
  {
    $this->localizationState = $localizationState;
  }
  
  public function getLocalizationState()
  {
    return $this->localizationState;
  }
  
  public function setLocalizedText($localizedText)
  {
    $this->localizedText = $localizedText;
  }
  
  public function getLocalizedText()
  {
    return $this->localizedText;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1Text::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1Text');
