<?php


namespace Google\Service\Gmail;

class LabelColor extends \Google\Model
{
  
  public $backgroundColor;
  
  public $textColor;

  
  public function setBackgroundColor($backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setTextColor($textColor)
  {
    $this->textColor = $textColor;
  }
  
  public function getTextColor()
  {
    return $this->textColor;
  }
}


class_alias(LabelColor::class, 'Google_Service_Gmail_LabelColor');
