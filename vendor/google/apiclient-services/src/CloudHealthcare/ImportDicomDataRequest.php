<?php


namespace Google\Service\CloudHealthcare;

class ImportDicomDataRequest extends \Google\Model
{
  protected $blobStorageSettingsType = BlobStorageSettings::class;
  protected $blobStorageSettingsDataType = '';
  protected $gcsSourceType = GoogleCloudHealthcareV1DicomGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setBlobStorageSettings(BlobStorageSettings $blobStorageSettings)
  {
    $this->blobStorageSettings = $blobStorageSettings;
  }
  
  public function getBlobStorageSettings()
  {
    return $this->blobStorageSettings;
  }
  
  public function setGcsSource(GoogleCloudHealthcareV1DicomGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportDicomDataRequest::class, 'Google_Service_CloudHealthcare_ImportDicomDataRequest');
