<?php


namespace Google\Service\ToolResults;

class ListPerfSampleSeriesResponse extends \Google\Collection
{
  protected $collection_key = 'perfSampleSeries';
  protected $perfSampleSeriesType = PerfSampleSeries::class;
  protected $perfSampleSeriesDataType = 'array';

  
  public function setPerfSampleSeries($perfSampleSeries)
  {
    $this->perfSampleSeries = $perfSampleSeries;
  }
  
  public function getPerfSampleSeries()
  {
    return $this->perfSampleSeries;
  }
}


class_alias(ListPerfSampleSeriesResponse::class, 'Google_Service_ToolResults_ListPerfSampleSeriesResponse');
