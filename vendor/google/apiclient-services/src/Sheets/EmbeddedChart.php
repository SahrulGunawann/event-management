<?php


namespace Google\Service\Sheets;

class EmbeddedChart extends \Google\Model
{
  protected $borderType = EmbeddedObjectBorder::class;
  protected $borderDataType = '';
  
  public $chartId;
  protected $positionType = EmbeddedObjectPosition::class;
  protected $positionDataType = '';
  protected $specType = ChartSpec::class;
  protected $specDataType = '';

  
  public function setBorder(EmbeddedObjectBorder $border)
  {
    $this->border = $border;
  }
  
  public function getBorder()
  {
    return $this->border;
  }
  
  public function setChartId($chartId)
  {
    $this->chartId = $chartId;
  }
  
  public function getChartId()
  {
    return $this->chartId;
  }
  
  public function setPosition(EmbeddedObjectPosition $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setSpec(ChartSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(EmbeddedChart::class, 'Google_Service_Sheets_EmbeddedChart');
