<?php


namespace Google\Service\Docs;

class ImageProperties extends \Google\Model
{
  
  public $angle;
  
  public $brightness;
  
  public $contentUri;
  
  public $contrast;
  protected $cropPropertiesType = CropProperties::class;
  protected $cropPropertiesDataType = '';
  
  public $sourceUri;
  
  public $transparency;

  
  public function setAngle($angle)
  {
    $this->angle = $angle;
  }
  
  public function getAngle()
  {
    return $this->angle;
  }
  
  public function setBrightness($brightness)
  {
    $this->brightness = $brightness;
  }
  
  public function getBrightness()
  {
    return $this->brightness;
  }
  
  public function setContentUri($contentUri)
  {
    $this->contentUri = $contentUri;
  }
  
  public function getContentUri()
  {
    return $this->contentUri;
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
  
  public function setSourceUri($sourceUri)
  {
    $this->sourceUri = $sourceUri;
  }
  
  public function getSourceUri()
  {
    return $this->sourceUri;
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


class_alias(ImageProperties::class, 'Google_Service_Docs_ImageProperties');
