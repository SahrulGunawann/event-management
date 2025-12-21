<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentStyleFontSize extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1beta1DocumentStyleFontSize::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentStyleFontSize');
