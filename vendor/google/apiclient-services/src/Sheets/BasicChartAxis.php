<?php


namespace Google\Service\Sheets;

class BasicChartAxis extends \Google\Model
{
  
  public const POSITION_BASIC_CHART_AXIS_POSITION_UNSPECIFIED = 'BASIC_CHART_AXIS_POSITION_UNSPECIFIED';
  
  public const POSITION_BOTTOM_AXIS = 'BOTTOM_AXIS';
  
  public const POSITION_LEFT_AXIS = 'LEFT_AXIS';
  
  public const POSITION_RIGHT_AXIS = 'RIGHT_AXIS';
  protected $formatType = TextFormat::class;
  protected $formatDataType = '';
  
  public $position;
  
  public $title;
  protected $titleTextPositionType = TextPosition::class;
  protected $titleTextPositionDataType = '';
  protected $viewWindowOptionsType = ChartAxisViewWindowOptions::class;
  protected $viewWindowOptionsDataType = '';

  
  public function setFormat(TextFormat $format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setPosition($position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTitleTextPosition(TextPosition $titleTextPosition)
  {
    $this->titleTextPosition = $titleTextPosition;
  }
  
  public function getTitleTextPosition()
  {
    return $this->titleTextPosition;
  }
  
  public function setViewWindowOptions(ChartAxisViewWindowOptions $viewWindowOptions)
  {
    $this->viewWindowOptions = $viewWindowOptions;
  }
  
  public function getViewWindowOptions()
  {
    return $this->viewWindowOptions;
  }
}


class_alias(BasicChartAxis::class, 'Google_Service_Sheets_BasicChartAxis');
