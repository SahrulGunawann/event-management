<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListSecuritySettingsResponse extends \Google\Collection
{
  protected $collection_key = 'securitySettings';
  
  public $nextPageToken;
  protected $securitySettingsType = GoogleCloudDialogflowCxV3SecuritySettings::class;
  protected $securitySettingsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecuritySettings($securitySettings)
  {
    $this->securitySettings = $securitySettings;
  }
  
  public function getSecuritySettings()
  {
    return $this->securitySettings;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListSecuritySettingsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListSecuritySettingsResponse');
