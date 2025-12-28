<?php


namespace Google\Service\Sheets;

class AddChartRequest extends \Google\Model
{
  protected $chartType = EmbeddedChart::class;
  protected $chartDataType = '';

  
  public function setChart(EmbeddedChart $chart)
  {
    $this->chart = $chart;
  }
  
  public function getChart()
  {
    return $this->chart;
  }
}


class_alias(AddChartRequest::class, 'Google_Service_Sheets_AddChartRequest');
