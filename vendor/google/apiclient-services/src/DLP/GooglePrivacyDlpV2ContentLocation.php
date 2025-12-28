<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ContentLocation extends \Google\Model
{
  
  public $containerName;
  
  public $containerTimestamp;
  
  public $containerVersion;
  protected $documentLocationType = GooglePrivacyDlpV2DocumentLocation::class;
  protected $documentLocationDataType = '';
  protected $imageLocationType = GooglePrivacyDlpV2ImageLocation::class;
  protected $imageLocationDataType = '';
  protected $metadataLocationType = GooglePrivacyDlpV2MetadataLocation::class;
  protected $metadataLocationDataType = '';
  protected $recordLocationType = GooglePrivacyDlpV2RecordLocation::class;
  protected $recordLocationDataType = '';

  
  public function setContainerName($containerName)
  {
    $this->containerName = $containerName;
  }
  
  public function getContainerName()
  {
    return $this->containerName;
  }
  
  public function setContainerTimestamp($containerTimestamp)
  {
    $this->containerTimestamp = $containerTimestamp;
  }
  
  public function getContainerTimestamp()
  {
    return $this->containerTimestamp;
  }
  
  public function setContainerVersion($containerVersion)
  {
    $this->containerVersion = $containerVersion;
  }
  
  public function getContainerVersion()
  {
    return $this->containerVersion;
  }
  
  public function setDocumentLocation(GooglePrivacyDlpV2DocumentLocation $documentLocation)
  {
    $this->documentLocation = $documentLocation;
  }
  
  public function getDocumentLocation()
  {
    return $this->documentLocation;
  }
  
  public function setImageLocation(GooglePrivacyDlpV2ImageLocation $imageLocation)
  {
    $this->imageLocation = $imageLocation;
  }
  
  public function getImageLocation()
  {
    return $this->imageLocation;
  }
  
  public function setMetadataLocation(GooglePrivacyDlpV2MetadataLocation $metadataLocation)
  {
    $this->metadataLocation = $metadataLocation;
  }
  
  public function getMetadataLocation()
  {
    return $this->metadataLocation;
  }
  
  public function setRecordLocation(GooglePrivacyDlpV2RecordLocation $recordLocation)
  {
    $this->recordLocation = $recordLocation;
  }
  
  public function getRecordLocation()
  {
    return $this->recordLocation;
  }
}


class_alias(GooglePrivacyDlpV2ContentLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2ContentLocation');
