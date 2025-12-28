<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2MetadataLocation extends \Google\Model
{
  
  public const TYPE_METADATATYPE_UNSPECIFIED = 'METADATATYPE_UNSPECIFIED';
  
  public const TYPE_STORAGE_METADATA = 'STORAGE_METADATA';
  protected $storageLabelType = GooglePrivacyDlpV2StorageMetadataLabel::class;
  protected $storageLabelDataType = '';
  
  public $type;

  
  public function setStorageLabel(GooglePrivacyDlpV2StorageMetadataLabel $storageLabel)
  {
    $this->storageLabel = $storageLabel;
  }
  
  public function getStorageLabel()
  {
    return $this->storageLabel;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GooglePrivacyDlpV2MetadataLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2MetadataLocation');
