<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageDimension extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1DocumentPageDimension::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageDimension');
