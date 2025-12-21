<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageBorderStyle extends \Google\Model
{
  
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


class_alias(AppsDynamiteStorageBorderStyle::class, 'Google_Service_CloudSearch_AppsDynamiteStorageBorderStyle');
