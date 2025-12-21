<?php


namespace Google\Service\CloudLifeSciences;

class PullStartedEvent extends \Google\Model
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


class_alias(PullStartedEvent::class, 'Google_Service_CloudLifeSciences_PullStartedEvent');
