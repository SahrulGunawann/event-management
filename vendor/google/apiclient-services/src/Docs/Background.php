<?php


namespace Google\Service\Docs;

class Background extends \Google\Model
{
  protected $colorType = OptionalColor::class;
  protected $colorDataType = '';

  
  public function setColor(OptionalColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
}


class_alias(Background::class, 'Google_Service_Docs_Background');
