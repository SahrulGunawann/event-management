<?php


namespace Google\Service\Slides;

class Outline extends \Google\Model
{
  
  public const DASH_STYLE_DASH_STYLE_UNSPECIFIED = 'DASH_STYLE_UNSPECIFIED';
  
  public const DASH_STYLE_SOLID = 'SOLID';
  
  public const DASH_STYLE_DOT = 'DOT';
  
  public const DASH_STYLE_DASH = 'DASH';
  
  public const DASH_STYLE_DASH_DOT = 'DASH_DOT';
  
  public const DASH_STYLE_LONG_DASH = 'LONG_DASH';
  
  public const DASH_STYLE_LONG_DASH_DOT = 'LONG_DASH_DOT';
  
  public const PROPERTY_STATE_RENDERED = 'RENDERED';
  
  public const PROPERTY_STATE_NOT_RENDERED = 'NOT_RENDERED';
  
  public const PROPERTY_STATE_INHERIT = 'INHERIT';
  
  public $dashStyle;
  protected $outlineFillType = OutlineFill::class;
  protected $outlineFillDataType = '';
  
  public $propertyState;
  protected $weightType = Dimension::class;
  protected $weightDataType = '';

  
  public function setDashStyle($dashStyle)
  {
    $this->dashStyle = $dashStyle;
  }
  
  public function getDashStyle()
  {
    return $this->dashStyle;
  }
  
  public function setOutlineFill(OutlineFill $outlineFill)
  {
    $this->outlineFill = $outlineFill;
  }
  
  public function getOutlineFill()
  {
    return $this->outlineFill;
  }
  
  public function setPropertyState($propertyState)
  {
    $this->propertyState = $propertyState;
  }
  
  public function getPropertyState()
  {
    return $this->propertyState;
  }
  
  public function setWeight(Dimension $weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(Outline::class, 'Google_Service_Slides_Outline');
