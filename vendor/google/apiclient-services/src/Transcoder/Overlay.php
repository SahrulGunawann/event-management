<?php


namespace Google\Service\Transcoder;

class Overlay extends \Google\Collection
{
  protected $collection_key = 'animations';
  protected $animationsType = Animation::class;
  protected $animationsDataType = 'array';
  protected $imageType = Image::class;
  protected $imageDataType = '';

  
  public function setAnimations($animations)
  {
    $this->animations = $animations;
  }
  
  public function getAnimations()
  {
    return $this->animations;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
}


class_alias(Overlay::class, 'Google_Service_Transcoder_Overlay');
