<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageDimension extends \Google\Model
{
  
  public $height;
  
  public $unit;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageDimension::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageDimension');
