<?php


namespace Google\Service\StreetViewPublish;

class PhotoResponse extends \Google\Model
{
  protected $photoType = Photo::class;
  protected $photoDataType = '';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setPhoto(Photo $photo)
  {
    $this->photo = $photo;
  }
  
  public function getPhoto()
  {
    return $this->photo;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PhotoResponse::class, 'Google_Service_StreetViewPublish_PhotoResponse');
