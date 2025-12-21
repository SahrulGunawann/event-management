<?php


namespace Google\Service\Slides;

class ShapeProperties extends \Google\Model
{
  
  public const CONTENT_ALIGNMENT_CONTENT_ALIGNMENT_UNSPECIFIED = 'CONTENT_ALIGNMENT_UNSPECIFIED';
  
  public const CONTENT_ALIGNMENT_CONTENT_ALIGNMENT_UNSUPPORTED = 'CONTENT_ALIGNMENT_UNSUPPORTED';
  
  public const CONTENT_ALIGNMENT_TOP = 'TOP';
  
  public const CONTENT_ALIGNMENT_MIDDLE = 'MIDDLE';
  
  public const CONTENT_ALIGNMENT_BOTTOM = 'BOTTOM';
  protected $autofitType = Autofit::class;
  protected $autofitDataType = '';
  
  public $contentAlignment;
  protected $linkType = Link::class;
  protected $linkDataType = '';
  protected $outlineType = Outline::class;
  protected $outlineDataType = '';
  protected $shadowType = Shadow::class;
  protected $shadowDataType = '';
  protected $shapeBackgroundFillType = ShapeBackgroundFill::class;
  protected $shapeBackgroundFillDataType = '';

  
  public function setAutofit(Autofit $autofit)
  {
    $this->autofit = $autofit;
  }
  
  public function getAutofit()
  {
    return $this->autofit;
  }
  
  public function setContentAlignment($contentAlignment)
  {
    $this->contentAlignment = $contentAlignment;
  }
  
  public function getContentAlignment()
  {
    return $this->contentAlignment;
  }
  
  public function setLink(Link $link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setOutline(Outline $outline)
  {
    $this->outline = $outline;
  }
  
  public function getOutline()
  {
    return $this->outline;
  }
  
  public function setShadow(Shadow $shadow)
  {
    $this->shadow = $shadow;
  }
  
  public function getShadow()
  {
    return $this->shadow;
  }
  
  public function setShapeBackgroundFill(ShapeBackgroundFill $shapeBackgroundFill)
  {
    $this->shapeBackgroundFill = $shapeBackgroundFill;
  }
  
  public function getShapeBackgroundFill()
  {
    return $this->shapeBackgroundFill;
  }
}


class_alias(ShapeProperties::class, 'Google_Service_Slides_ShapeProperties');
