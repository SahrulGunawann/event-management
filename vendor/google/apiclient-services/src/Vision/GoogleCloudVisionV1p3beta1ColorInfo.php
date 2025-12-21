<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1ColorInfo extends \Google\Model
{
  protected $colorType = Color::class;
  protected $colorDataType = '';
  
  public $pixelFraction;
  
  public $score;

  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setPixelFraction($pixelFraction)
  {
    $this->pixelFraction = $pixelFraction;
  }
  
  public function getPixelFraction()
  {
    return $this->pixelFraction;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudVisionV1p3beta1ColorInfo::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1ColorInfo');
