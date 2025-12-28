<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadata extends \Google\Model
{
  protected $photoIdType = AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadataPhotoId::class;
  protected $photoIdDataType = '';
  
  public $updateTimestampUsec;

  
  public function setPhotoId(AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadataPhotoId $photoId)
  {
    $this->photoId = $photoId;
  }
  
  public function getPhotoId()
  {
    return $this->photoId;
  }
  
  public function setUpdateTimestampUsec($updateTimestampUsec)
  {
    $this->updateTimestampUsec = $updateTimestampUsec;
  }
  
  public function getUpdateTimestampUsec()
  {
    return $this->updateTimestampUsec;
  }
}


class_alias(AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadata');
