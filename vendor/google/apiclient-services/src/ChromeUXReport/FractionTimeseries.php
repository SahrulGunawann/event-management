<?php


namespace Google\Service\ChromeUXReport;

class FractionTimeseries extends \Google\Collection
{
  protected $collection_key = 'fractions';
  
  public $fractions;

  public function setFractions($fractions)
  {
    $this->fractions = $fractions;
  }
  public function getFractions()
  {
    return $this->fractions;
  }
}


class_alias(FractionTimeseries::class, 'Google_Service_ChromeUXReport_FractionTimeseries');
