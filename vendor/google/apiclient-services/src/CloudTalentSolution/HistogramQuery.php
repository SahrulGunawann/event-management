<?php


namespace Google\Service\CloudTalentSolution;

class HistogramQuery extends \Google\Model
{
  
  public $histogramQuery;

  
  public function setHistogramQuery($histogramQuery)
  {
    $this->histogramQuery = $histogramQuery;
  }
  
  public function getHistogramQuery()
  {
    return $this->histogramQuery;
  }
}


class_alias(HistogramQuery::class, 'Google_Service_CloudTalentSolution_HistogramQuery');
