<?php


namespace Google\Service\Sheets;

class DataLabel extends \Google\Model
{
  
  public const PLACEMENT_DATA_LABEL_PLACEMENT_UNSPECIFIED = 'DATA_LABEL_PLACEMENT_UNSPECIFIED';
  
  public const PLACEMENT_CENTER = 'CENTER';
  
  public const PLACEMENT_LEFT = 'LEFT';
  
  public const PLACEMENT_RIGHT = 'RIGHT';
  
  public const PLACEMENT_ABOVE = 'ABOVE';
  
  public const PLACEMENT_BELOW = 'BELOW';
  
  public const PLACEMENT_INSIDE_END = 'INSIDE_END';
  
  public const PLACEMENT_INSIDE_BASE = 'INSIDE_BASE';
  
  public const PLACEMENT_OUTSIDE_END = 'OUTSIDE_END';
  
  public const TYPE_DATA_LABEL_TYPE_UNSPECIFIED = 'DATA_LABEL_TYPE_UNSPECIFIED';
  
  public const TYPE_NONE = 'NONE';
  
  public const TYPE_DATA = 'DATA';
  
  public const TYPE_CUSTOM = 'CUSTOM';
  protected $customLabelDataType = ChartData::class;
  protected $customLabelDataDataType = '';
  
  public $placement;
  protected $textFormatType = TextFormat::class;
  protected $textFormatDataType = '';
  
  public $type;

  
  public function setCustomLabelData(ChartData $customLabelData)
  {
    $this->customLabelData = $customLabelData;
  }
  
  public function getCustomLabelData()
  {
    return $this->customLabelData;
  }
  
  public function setPlacement($placement)
  {
    $this->placement = $placement;
  }
  
  public function getPlacement()
  {
    return $this->placement;
  }
  
  public function setTextFormat(TextFormat $textFormat)
  {
    $this->textFormat = $textFormat;
  }
  
  public function getTextFormat()
  {
    return $this->textFormat;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DataLabel::class, 'Google_Service_Sheets_DataLabel');
