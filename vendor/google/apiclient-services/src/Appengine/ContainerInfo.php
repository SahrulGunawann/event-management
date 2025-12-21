<?php


namespace Google\Service\Appengine;

class ContainerInfo extends \Google\Model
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


class_alias(ContainerInfo::class, 'Google_Service_Appengine_ContainerInfo');
