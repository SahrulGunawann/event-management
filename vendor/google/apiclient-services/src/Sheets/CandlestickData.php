<?php


namespace Google\Service\Sheets;

class CandlestickData extends \Google\Model
{
  protected $closeSeriesType = CandlestickSeries::class;
  protected $closeSeriesDataType = '';
  protected $highSeriesType = CandlestickSeries::class;
  protected $highSeriesDataType = '';
  protected $lowSeriesType = CandlestickSeries::class;
  protected $lowSeriesDataType = '';
  protected $openSeriesType = CandlestickSeries::class;
  protected $openSeriesDataType = '';

  
  public function setCloseSeries(CandlestickSeries $closeSeries)
  {
    $this->closeSeries = $closeSeries;
  }
  
  public function getCloseSeries()
  {
    return $this->closeSeries;
  }
  
  public function setHighSeries(CandlestickSeries $highSeries)
  {
    $this->highSeries = $highSeries;
  }
  
  public function getHighSeries()
  {
    return $this->highSeries;
  }
  
  public function setLowSeries(CandlestickSeries $lowSeries)
  {
    $this->lowSeries = $lowSeries;
  }
  
  public function getLowSeries()
  {
    return $this->lowSeries;
  }
  
  public function setOpenSeries(CandlestickSeries $openSeries)
  {
    $this->openSeries = $openSeries;
  }
  
  public function getOpenSeries()
  {
    return $this->openSeries;
  }
}


class_alias(CandlestickData::class, 'Google_Service_Sheets_CandlestickData');
