<?php


namespace Google\Service\CloudTalentSolution;

class HistogramQueryResult extends \Google\Model
{
  
  public $histogram;
  
  public $histogramQuery;

  
  public function setHistogram($histogram)
  {
    $this->histogram = $histogram;
  }
  
  public function getHistogram()
  {
    return $this->histogram;
  }
  
  public function setHistogramQuery($histogramQuery)
  {
    $this->histogramQuery = $histogramQuery;
  }
  
  public function getHistogramQuery()
  {
    return $this->histogramQuery;
  }
}


class_alias(HistogramQueryResult::class, 'Google_Service_CloudTalentSolution_HistogramQueryResult');
