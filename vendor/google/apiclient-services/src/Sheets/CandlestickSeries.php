<?php


namespace Google\Service\Sheets;

class CandlestickSeries extends \Google\Model
{
  protected $dataType = ChartData::class;
  protected $dataDataType = '';

  
  public function setData(ChartData $data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
}


class_alias(CandlestickSeries::class, 'Google_Service_Sheets_CandlestickSeries');
