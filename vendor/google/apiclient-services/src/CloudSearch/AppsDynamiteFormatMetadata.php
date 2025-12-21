<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteFormatMetadata extends \Google\Model
{
  
  public $fontColor;
  
  public $formatType;

  
  public function setFontColor($fontColor)
  {
    $this->fontColor = $fontColor;
  }
  
  public function getFontColor()
  {
    return $this->fontColor;
  }
  
  public function setFormatType($formatType)
  {
    $this->formatType = $formatType;
  }
  
  public function getFormatType()
  {
    return $this->formatType;
  }
}


class_alias(AppsDynamiteFormatMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteFormatMetadata');
