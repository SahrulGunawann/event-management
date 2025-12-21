<?php


namespace Google\Service\Sheets;

class OrgChartSpec extends \Google\Model
{
  
  public const NODE_SIZE_ORG_CHART_LABEL_SIZE_UNSPECIFIED = 'ORG_CHART_LABEL_SIZE_UNSPECIFIED';
  
  public const NODE_SIZE_SMALL = 'SMALL';
  
  public const NODE_SIZE_MEDIUM = 'MEDIUM';
  
  public const NODE_SIZE_LARGE = 'LARGE';
  protected $labelsType = ChartData::class;
  protected $labelsDataType = '';
  protected $nodeColorType = Color::class;
  protected $nodeColorDataType = '';
  protected $nodeColorStyleType = ColorStyle::class;
  protected $nodeColorStyleDataType = '';
  
  public $nodeSize;
  protected $parentLabelsType = ChartData::class;
  protected $parentLabelsDataType = '';
  protected $selectedNodeColorType = Color::class;
  protected $selectedNodeColorDataType = '';
  protected $selectedNodeColorStyleType = ColorStyle::class;
  protected $selectedNodeColorStyleDataType = '';
  protected $tooltipsType = ChartData::class;
  protected $tooltipsDataType = '';

  
  public function setLabels(ChartData $labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setNodeColor(Color $nodeColor)
  {
    $this->nodeColor = $nodeColor;
  }
  
  public function getNodeColor()
  {
    return $this->nodeColor;
  }
  
  public function setNodeColorStyle(ColorStyle $nodeColorStyle)
  {
    $this->nodeColorStyle = $nodeColorStyle;
  }
  
  public function getNodeColorStyle()
  {
    return $this->nodeColorStyle;
  }
  
  public function setNodeSize($nodeSize)
  {
    $this->nodeSize = $nodeSize;
  }
  
  public function getNodeSize()
  {
    return $this->nodeSize;
  }
  
  public function setParentLabels(ChartData $parentLabels)
  {
    $this->parentLabels = $parentLabels;
  }
  
  public function getParentLabels()
  {
    return $this->parentLabels;
  }
  
  public function setSelectedNodeColor(Color $selectedNodeColor)
  {
    $this->selectedNodeColor = $selectedNodeColor;
  }
  
  public function getSelectedNodeColor()
  {
    return $this->selectedNodeColor;
  }
  
  public function setSelectedNodeColorStyle(ColorStyle $selectedNodeColorStyle)
  {
    $this->selectedNodeColorStyle = $selectedNodeColorStyle;
  }
  
  public function getSelectedNodeColorStyle()
  {
    return $this->selectedNodeColorStyle;
  }
  
  public function setTooltips(ChartData $tooltips)
  {
    $this->tooltips = $tooltips;
  }
  
  public function getTooltips()
  {
    return $this->tooltips;
  }
}


class_alias(OrgChartSpec::class, 'Google_Service_Sheets_OrgChartSpec');
