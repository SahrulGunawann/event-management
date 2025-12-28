<?php


namespace Google\Service\ManufacturerCenter;

class FeatureDescription extends \Google\Model
{
  
  public $headline;
  protected $imageType = Image::class;
  protected $imageDataType = '';
  
  public $text;

  
  public function setHeadline($headline)
  {
    $this->headline = $headline;
  }
  
  public function getHeadline()
  {
    return $this->headline;
  }
  
  public function setImage(Image $image)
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


class_alias(FeatureDescription::class, 'Google_Service_ManufacturerCenter_FeatureDescription');
