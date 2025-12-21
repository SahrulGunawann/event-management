<?php


namespace Google\Service\FirebaseAppHosting;

class ContainerSource extends \Google\Model
{
  
  public $image;

  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
}


class_alias(ContainerSource::class, 'Google_Service_FirebaseAppHosting_ContainerSource');
