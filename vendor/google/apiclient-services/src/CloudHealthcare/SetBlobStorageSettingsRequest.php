<?php


namespace Google\Service\CloudHealthcare;

class SetBlobStorageSettingsRequest extends \Google\Model
{
  protected $blobStorageSettingsType = BlobStorageSettings::class;
  protected $blobStorageSettingsDataType = '';
  protected $filterConfigType = DicomFilterConfig::class;
  protected $filterConfigDataType = '';

  
  public function setBlobStorageSettings(BlobStorageSettings $blobStorageSettings)
  {
    $this->blobStorageSettings = $blobStorageSettings;
  }
  
  public function getBlobStorageSettings()
  {
    return $this->blobStorageSettings;
  }
  
  public function setFilterConfig(DicomFilterConfig $filterConfig)
  {
    $this->filterConfig = $filterConfig;
  }
  
  public function getFilterConfig()
  {
    return $this->filterConfig;
  }
}


class_alias(SetBlobStorageSettingsRequest::class, 'Google_Service_CloudHealthcare_SetBlobStorageSettingsRequest');
