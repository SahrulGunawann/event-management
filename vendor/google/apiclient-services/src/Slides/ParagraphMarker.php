<?php


namespace Google\Service\Slides;

class ParagraphMarker extends \Google\Model
{
  protected $bulletType = Bullet::class;
  protected $bulletDataType = '';
  protected $styleType = ParagraphStyle::class;
  protected $styleDataType = '';

  
  public function setBullet(Bullet $bullet)
  {
    $this->bullet = $bullet;
  }
  
  public function getBullet()
  {
    return $this->bullet;
  }
  
  public function setStyle(ParagraphStyle $style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
}


class_alias(ParagraphMarker::class, 'Google_Service_Slides_ParagraphMarker');
