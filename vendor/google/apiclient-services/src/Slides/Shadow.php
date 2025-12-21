<?php


namespace Google\Service\Slides;

class Shadow extends \Google\Model
{
  
  public const ALIGNMENT_RECTANGLE_POSITION_UNSPECIFIED = 'RECTANGLE_POSITION_UNSPECIFIED';
  
  public const ALIGNMENT_TOP_LEFT = 'TOP_LEFT';
  
  public const ALIGNMENT_TOP_CENTER = 'TOP_CENTER';
  
  public const ALIGNMENT_TOP_RIGHT = 'TOP_RIGHT';
  
  public const ALIGNMENT_LEFT_CENTER = 'LEFT_CENTER';
  
  public const ALIGNMENT_CENTER = 'CENTER';
  
  public const ALIGNMENT_RIGHT_CENTER = 'RIGHT_CENTER';
  
  public const ALIGNMENT_BOTTOM_LEFT = 'BOTTOM_LEFT';
  
  public const ALIGNMENT_BOTTOM_CENTER = 'BOTTOM_CENTER';
  
  public const ALIGNMENT_BOTTOM_RIGHT = 'BOTTOM_RIGHT';
  
  public const PROPERTY_STATE_RENDERED = 'RENDERED';
  
  public const PROPERTY_STATE_NOT_RENDERED = 'NOT_RENDERED';
  
  public const PROPERTY_STATE_INHERIT = 'INHERIT';
  
  public const TYPE_SHADOW_TYPE_UNSPECIFIED = 'SHADOW_TYPE_UNSPECIFIED';
  
  public const TYPE_OUTER = 'OUTER';
  
  public $alignment;
  
  public $alpha;
  protected $blurRadiusType = Dimension::class;
  protected $blurRadiusDataType = '';
  protected $colorType = OpaqueColor::class;
  protected $colorDataType = '';
  
  public $propertyState;
  
  public $rotateWithShape;
  protected $transformType = AffineTransform::class;
  protected $transformDataType = '';
  
  public $type;

  
  public function setAlignment($alignment)
  {
    $this->alignment = $alignment;
  }
  
  public function getAlignment()
  {
    return $this->alignment;
  }
  
  public function setAlpha($alpha)
  {
    $this->alpha = $alpha;
  }
  
  public function getAlpha()
  {
    return $this->alpha;
  }
  
  public function setBlurRadius(Dimension $blurRadius)
  {
    $this->blurRadius = $blurRadius;
  }
  
  public function getBlurRadius()
  {
    return $this->blurRadius;
  }
  
  public function setColor(OpaqueColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setPropertyState($propertyState)
  {
    $this->propertyState = $propertyState;
  }
  
  public function getPropertyState()
  {
    return $this->propertyState;
  }
  
  public function setRotateWithShape($rotateWithShape)
  {
    $this->rotateWithShape = $rotateWithShape;
  }
  
  public function getRotateWithShape()
  {
    return $this->rotateWithShape;
  }
  
  public function setTransform(AffineTransform $transform)
  {
    $this->transform = $transform;
  }
  
  public function getTransform()
  {
    return $this->transform;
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


class_alias(Shadow::class, 'Google_Service_Slides_Shadow');
