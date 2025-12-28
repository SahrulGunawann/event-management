<?php


namespace Google\Service\ChromeUXReport;

class Metric extends \Google\Collection
{
  protected $collection_key = 'histogram';
  
  public $fractions;
  protected $histogramType = Bin::class;
  protected $histogramDataType = 'array';
  protected $percentilesType = Percentiles::class;
  protected $percentilesDataType = '';

  public function setFractions($fractions)
  {
    $this->fractions = $fractions;
  }
  public function getFractions()
  {
    return $this->fractions;
  }
  
  public function setHistogram($histogram)
  {
    $this->histogram = $histogram;
  }
  
  public function getHistogram()
  {
    return $this->histogram;
  }
  
  public function setPercentiles(Percentiles $percentiles)
  {
    $this->percentiles = $percentiles;
  }
  
  public function getPercentiles()
  {
    return $this->percentiles;
  }
}


class_alias(Metric::class, 'Google_Service_ChromeUXReport_Metric');
