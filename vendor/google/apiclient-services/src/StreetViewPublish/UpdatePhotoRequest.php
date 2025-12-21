<?php


namespace Google\Service\StreetViewPublish;

class UpdatePhotoRequest extends \Google\Model
{
  protected $photoType = Photo::class;
  protected $photoDataType = '';
  
  public $updateMask;

  
  public function setPhoto(Photo $photo)
  {
    $this->photo = $photo;
  }
  
  public function getPhoto()
  {
    return $this->photo;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdatePhotoRequest::class, 'Google_Service_StreetViewPublish_UpdatePhotoRequest');
