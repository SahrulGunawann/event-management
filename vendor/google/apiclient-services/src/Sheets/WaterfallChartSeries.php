<?php


namespace Google\Service\Sheets;

class WaterfallChartSeries extends \Google\Collection
{
  protected $collection_key = 'customSubtotals';
  protected $customSubtotalsType = WaterfallChartCustomSubtotal::class;
  protected $customSubtotalsDataType = 'array';
  protected $dataType = ChartData::class;
  protected $dataDataType = '';
  protected $dataLabelType = DataLabel::class;
  protected $dataLabelDataType = '';
  
  public $hideTrailingSubtotal;
  protected $negativeColumnsStyleType = WaterfallChartColumnStyle::class;
  protected $negativeColumnsStyleDataType = '';
  protected $positiveColumnsStyleType = WaterfallChartColumnStyle::class;
  protected $positiveColumnsStyleDataType = '';
  protected $subtotalColumnsStyleType = WaterfallChartColumnStyle::class;
  protected $subtotalColumnsStyleDataType = '';

  
  public function setCustomSubtotals($customSubtotals)
  {
    $this->customSubtotals = $customSubtotals;
  }
  
  public function getCustomSubtotals()
  {
    return $this->customSubtotals;
  }
  
  public function setData(ChartData $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDataLabel(DataLabel $dataLabel)
  {
    $this->dataLabel = $dataLabel;
  }
  
  public function getDataLabel()
  {
    return $this->dataLabel;
  }
  
  public function setHideTrailingSubtotal($hideTrailingSubtotal)
  {
    $this->hideTrailingSubtotal = $hideTrailingSubtotal;
  }
  
  public function getHideTrailingSubtotal()
  {
    return $this->hideTrailingSubtotal;
  }
  
  public function setNegativeColumnsStyle(WaterfallChartColumnStyle $negativeColumnsStyle)
  {
    $this->negativeColumnsStyle = $negativeColumnsStyle;
  }
  
  public function getNegativeColumnsStyle()
  {
    return $this->negativeColumnsStyle;
  }
  
  public function setPositiveColumnsStyle(WaterfallChartColumnStyle $positiveColumnsStyle)
  {
    $this->positiveColumnsStyle = $positiveColumnsStyle;
  }
  
  public function getPositiveColumnsStyle()
  {
    return $this->positiveColumnsStyle;
  }
  
  public function setSubtotalColumnsStyle(WaterfallChartColumnStyle $subtotalColumnsStyle)
  {
    $this->subtotalColumnsStyle = $subtotalColumnsStyle;
  }
  
  public function getSubtotalColumnsStyle()
  {
    return $this->subtotalColumnsStyle;
  }
}


class_alias(WaterfallChartSeries::class, 'Google_Service_Sheets_WaterfallChartSeries');
