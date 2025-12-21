<?php


namespace Google\Service\CloudSearch;

class BorderStyle extends \Google\Model
{
  
  public $cornerRadius;
  
  public $strokeColor;
  
  public $type;

  
  public function setCornerRadius($cornerRadius)
  {
    $this->cornerRadius = $cornerRadius;
  }
  
  public function getCornerRadius()
  {
    return $this->cornerRadius;
  }
  
  public function setStrokeColor($strokeColor)
  {
    $this->strokeColor = $strokeColor;
  }
  
  public function getStrokeColor()
  {
    return $this->strokeColor;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(BorderStyle::class, 'Google_Service_CloudSearch_BorderStyle');
