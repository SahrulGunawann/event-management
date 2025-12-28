<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentStyleFontSize extends \Google\Model
{
  
  public $size;
  
  public $unit;

  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentStyleFontSize::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentStyleFontSize');
