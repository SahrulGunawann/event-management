<?php


namespace Google\Service\Sheets;

class WaterfallChartDomain extends \Google\Model
{
  protected $dataType = ChartData::class;
  protected $dataDataType = '';
  
  public $reversed;

  
  public function setData(ChartData $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setReversed($reversed)
  {
    $this->reversed = $reversed;
  }
  
  public function getReversed()
  {
    return $this->reversed;
  }
}


class_alias(WaterfallChartDomain::class, 'Google_Service_Sheets_WaterfallChartDomain');
