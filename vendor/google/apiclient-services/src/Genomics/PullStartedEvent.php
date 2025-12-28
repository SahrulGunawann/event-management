<?php


namespace Google\Service\Genomics;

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


class_alias(PullStartedEvent::class, 'Google_Service_Genomics_PullStartedEvent');
