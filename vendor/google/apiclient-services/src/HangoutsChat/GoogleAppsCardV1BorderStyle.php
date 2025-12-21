<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1BorderStyle extends \Google\Model
{
  
  public const TYPE_BORDER_TYPE_UNSPECIFIED = 'BORDER_TYPE_UNSPECIFIED';
  
  public const TYPE_NO_BORDER = 'NO_BORDER';
  
  public const TYPE_STROKE = 'STROKE';
  
  public $cornerRadius;
  protected $strokeColorType = Color::class;
  protected $strokeColorDataType = '';
  
  public $type;

  
  public function setCornerRadius($cornerRadius)
  {
    $this->cornerRadius = $cornerRadius;
  }
  
  public function getCornerRadius()
  {
    return $this->cornerRadius;
  }
  
  public function setStrokeColor(Color $strokeColor)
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


class_alias(GoogleAppsCardV1BorderStyle::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1BorderStyle');
