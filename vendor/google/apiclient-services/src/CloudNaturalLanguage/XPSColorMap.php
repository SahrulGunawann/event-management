<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSColorMap extends \Google\Model
{
  
  public $annotationSpecIdToken;
  protected $colorType = Color::class;
  protected $colorDataType = '';
  
  public $displayName;
  protected $intColorType = XPSColorMapIntColor::class;
  protected $intColorDataType = '';

  
  public function setAnnotationSpecIdToken($annotationSpecIdToken)
  {
    $this->annotationSpecIdToken = $annotationSpecIdToken;
  }
  
  public function getAnnotationSpecIdToken()
  {
    return $this->annotationSpecIdToken;
  }
  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIntColor(XPSColorMapIntColor $intColor)
  {
    $this->intColor = $intColor;
  }
  
  public function getIntColor()
  {
    return $this->intColor;
  }
}


class_alias(XPSColorMap::class, 'Google_Service_CloudNaturalLanguage_XPSColorMap');
