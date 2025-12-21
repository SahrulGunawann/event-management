<?php


namespace Google\Service\Sheets;

class LineStyle extends \Google\Model
{
  
  public const TYPE_LINE_DASH_TYPE_UNSPECIFIED = 'LINE_DASH_TYPE_UNSPECIFIED';
  
  public const TYPE_INVISIBLE = 'INVISIBLE';
  
  public const TYPE_CUSTOM = 'CUSTOM';
  
  public const TYPE_SOLID = 'SOLID';
  
  public const TYPE_DOTTED = 'DOTTED';
  
  public const TYPE_MEDIUM_DASHED = 'MEDIUM_DASHED';
  
  public const TYPE_MEDIUM_DASHED_DOTTED = 'MEDIUM_DASHED_DOTTED';
  
  public const TYPE_LONG_DASHED = 'LONG_DASHED';
  
  public const TYPE_LONG_DASHED_DOTTED = 'LONG_DASHED_DOTTED';
  
  public $type;
  
  public $width;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(LineStyle::class, 'Google_Service_Sheets_LineStyle');
