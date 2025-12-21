<?php


namespace Google\Service\Vision;

class ImageSource extends \Google\Model
{
  
  public $gcsImageUri;
  
  public $imageUri;

  
  public function setGcsImageUri($gcsImageUri)
  {
    $this->gcsImageUri = $gcsImageUri;
  }
  
  public function getGcsImageUri()
  {
    return $this->gcsImageUri;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
}


class_alias(ImageSource::class, 'Google_Service_Vision_ImageSource');
