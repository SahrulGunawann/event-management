<?php


namespace Google\Service\Sheets;

class AddChartResponse extends \Google\Model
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


class_alias(AddChartResponse::class, 'Google_Service_Sheets_AddChartResponse');
