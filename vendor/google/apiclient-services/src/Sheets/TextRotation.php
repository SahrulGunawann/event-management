<?php


namespace Google\Service\Sheets;

class TextRotation extends \Google\Model
{
  
  public $angle;
  
  public $vertical;

  
  public function setAngle($angle)
  {
    $this->angle = $angle;
  }
  
  public function getAngle()
  {
    return $this->angle;
  }
  
  public function setVertical($vertical)
  {
    $this->vertical = $vertical;
  }
  
  public function getVertical()
  {
    return $this->vertical;
  }
}


class_alias(TextRotation::class, 'Google_Service_Sheets_TextRotation');
