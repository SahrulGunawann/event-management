<?php


namespace Google\Service\AIPlatformNotebooks;

class ImageRelease extends \Google\Model
{
  
  public $imageName;
  
  public $releaseName;

  
  public function setImageName($imageName)
  {
    $this->imageName = $imageName;
  }
  
  public function getImageName()
  {
    return $this->imageName;
  }
  
  public function setReleaseName($releaseName)
  {
    $this->releaseName = $releaseName;
  }
  
  public function getReleaseName()
  {
    return $this->releaseName;
  }
}


class_alias(ImageRelease::class, 'Google_Service_AIPlatformNotebooks_ImageRelease');
