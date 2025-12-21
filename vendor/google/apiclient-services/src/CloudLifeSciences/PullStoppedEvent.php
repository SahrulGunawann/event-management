<?php


namespace Google\Service\CloudLifeSciences;

class PullStoppedEvent extends \Google\Model
{
  
  public $imageUri;

  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
}


class_alias(PullStoppedEvent::class, 'Google_Service_CloudLifeSciences_PullStoppedEvent');
