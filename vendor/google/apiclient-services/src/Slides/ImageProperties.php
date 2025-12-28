<?php


namespace Google\Service\Slides;

class ImageProperties extends \Google\Model
{
  
  public $brightness;
  
  public $contrast;
  protected $cropPropertiesType = CropProperties::class;
  protected $cropPropertiesDataType = '';
  protected $linkType = Link::class;
  protected $linkDataType = '';
  protected $outlineType = Outline::class;
  protected $outlineDataType = '';
  protected $recolorType = Recolor::class;
  protected $recolorDataType = '';
  protected $shadowType = Shadow::class;
  protected $shadowDataType = '';
  
  public $transparency;

  
  public function setBrightness($brightness)
  {
    $this->brightness = $brightness;
  }
  
  public function getBrightness()
  {
    return $this->brightness;
  }
  
  public function setContrast($contrast)
  {
    $this->contrast = $contrast;
  }
  
  public function getContrast()
  {
    return $this->contrast;
  }
  
  public function setCropProperties(CropProperties $cropProperties)
  {
    $this->cropProperties = $cropProperties;
  }
  
  public function getCropProperties()
  {
    return $this->cropProperties;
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
  
  public function setRecolor(Recolor $recolor)
  {
    $this->recolor = $recolor;
  }
  
  public function getRecolor()
  {
    return $this->recolor;
  }
  
  public function setShadow(Shadow $shadow)
  {
    $this->shadow = $shadow;
  }
  
  public function getShadow()
  {
    return $this->shadow;
  }
  
  public function setTransparency($transparency)
  {
    $this->transparency = $transparency;
  }
  
  public function getTransparency()
  {
    return $this->transparency;
  }
}


class_alias(ImageProperties::class, 'Google_Service_Slides_ImageProperties');
