<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadataPhotoId extends \Google\Model
{
  
  public $photoId;
  
  public $userId;

  
  public function setPhotoId($photoId)
  {
    $this->photoId = $photoId;
  }
  
  public function getPhotoId()
  {
    return $this->photoId;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadataPhotoId::class, 'Google_Service_CloudSearch_AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadataPhotoId');
