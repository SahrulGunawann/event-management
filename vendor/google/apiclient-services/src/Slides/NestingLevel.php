<?php


namespace Google\Service\Slides;

class NestingLevel extends \Google\Model
{
  protected $bulletStyleType = TextStyle::class;
  protected $bulletStyleDataType = '';

  
  public function setBulletStyle(TextStyle $bulletStyle)
  {
    $this->bulletStyle = $bulletStyle;
  }
  
  public function getBulletStyle()
  {
    return $this->bulletStyle;
  }
}


class_alias(NestingLevel::class, 'Google_Service_Slides_NestingLevel');
