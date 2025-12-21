<?php


namespace Google\Service\CloudSearch;

class LegacyUploadMetadata extends \Google\Model
{
  
  public $legacyUniqueId;
  protected $uploadMetadataType = UploadMetadata::class;
  protected $uploadMetadataDataType = '';

  
  public function setLegacyUniqueId($legacyUniqueId)
  {
    $this->legacyUniqueId = $legacyUniqueId;
  }
  
  public function getLegacyUniqueId()
  {
    return $this->legacyUniqueId;
  }
  
  public function setUploadMetadata(UploadMetadata $uploadMetadata)
  {
    $this->uploadMetadata = $uploadMetadata;
  }
  
  public function getUploadMetadata()
  {
    return $this->uploadMetadata;
  }
}


class_alias(LegacyUploadMetadata::class, 'Google_Service_CloudSearch_LegacyUploadMetadata');
