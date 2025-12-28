<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1beta1WorkloadCJISSettings extends \Google\Model
{
  protected $kmsSettingsType = GoogleCloudAssuredworkloadsV1beta1WorkloadKMSSettings::class;
  protected $kmsSettingsDataType = '';

  
  public function setKmsSettings(GoogleCloudAssuredworkloadsV1beta1WorkloadKMSSettings $kmsSettings)
  {
    $this->kmsSettings = $kmsSettings;
  }
  
  public function getKmsSettings()
  {
    return $this->kmsSettings;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1beta1WorkloadCJISSettings::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1beta1WorkloadCJISSettings');
