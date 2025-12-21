<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteDriveMetadataLegacyUploadMetadata extends \Google\Model
{
  
  public $legacyUniqueId;
  protected $uploadMetadataType = AppsDynamiteUploadMetadata::class;
  protected $uploadMetadataDataType = '';

  
  public function setLegacyUniqueId($legacyUniqueId)
  {
    $this->legacyUniqueId = $legacyUniqueId;
  }
  
  public function getLegacyUniqueId()
  {
    return $this->legacyUniqueId;
  }
  
  public function setUploadMetadata(AppsDynamiteUploadMetadata $uploadMetadata)
  {
    $this->uploadMetadata = $uploadMetadata;
  }
  
  public function getUploadMetadata()
  {
    return $this->uploadMetadata;
  }
}


class_alias(AppsDynamiteDriveMetadataLegacyUploadMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteDriveMetadataLegacyUploadMetadata');
