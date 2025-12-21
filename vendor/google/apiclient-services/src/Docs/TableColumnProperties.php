<?php


namespace Google\Service\Docs;

class TableColumnProperties extends \Google\Model
{
  
  public const WIDTH_TYPE_WIDTH_TYPE_UNSPECIFIED = 'WIDTH_TYPE_UNSPECIFIED';
  
  public const WIDTH_TYPE_EVENLY_DISTRIBUTED = 'EVENLY_DISTRIBUTED';
  
  public const WIDTH_TYPE_FIXED_WIDTH = 'FIXED_WIDTH';
  protected $widthDataType = '';
  
  public $widthType;

  
  public function setWidth(Dimension $width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
  
  public function setWidthType($widthType)
  {
    $this->widthType = $widthType;
  }
  
  public function getWidthType()
  {
    return $this->widthType;
  }
}


class_alias(TableColumnProperties::class, 'Google_Service_Docs_TableColumnProperties');
