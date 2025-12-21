<?php


namespace Google\Service\Books;

class VolumeVolumeInfoReadingModes extends \Google\Model
{
  
  public $image;
  
  public $text;

  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(VolumeVolumeInfoReadingModes::class, 'Google_Service_Books_VolumeVolumeInfoReadingModes');
