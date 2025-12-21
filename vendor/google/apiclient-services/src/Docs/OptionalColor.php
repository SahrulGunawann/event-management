<?php


namespace Google\Service\Docs;

class OptionalColor extends \Google\Model
{
  protected $colorType = Color::class;
  protected $colorDataType = '';

  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
}


class_alias(OptionalColor::class, 'Google_Service_Docs_OptionalColor');
