<?php


namespace Google\Service\ChromeUXReport;

class MetricTimeseries extends \Google\Collection
{
  protected $collection_key = 'histogramTimeseries';
  protected $fractionTimeseriesType = FractionTimeseries::class;
  protected $fractionTimeseriesDataType = 'map';
  protected $histogramTimeseriesType = TimeseriesBin::class;
  protected $histogramTimeseriesDataType = 'array';
  protected $percentilesTimeseriesType = TimeseriesPercentiles::class;
  protected $percentilesTimeseriesDataType = '';

  
  public function setFractionTimeseries($fractionTimeseries)
  {
    $this->fractionTimeseries = $fractionTimeseries;
  }
  
  public function getFractionTimeseries()
  {
    return $this->fractionTimeseries;
  }
  
  public function setHistogramTimeseries($histogramTimeseries)
  {
    $this->histogramTimeseries = $histogramTimeseries;
  }
  
  public function getHistogramTimeseries()
  {
    return $this->histogramTimeseries;
  }
  
  public function setPercentilesTimeseries(TimeseriesPercentiles $percentilesTimeseries)
  {
    $this->percentilesTimeseries = $percentilesTimeseries;
  }
  
  public function getPercentilesTimeseries()
  {
    return $this->percentilesTimeseries;
  }
}


class_alias(MetricTimeseries::class, 'Google_Service_ChromeUXReport_MetricTimeseries');
