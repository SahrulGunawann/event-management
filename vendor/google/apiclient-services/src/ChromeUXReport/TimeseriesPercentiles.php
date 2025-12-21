<?php


namespace Google\Service\ChromeUXReport;

class TimeseriesPercentiles extends \Google\Collection
{
  protected $collection_key = 'p75s';
  
  public $p75s;

  
  public function setP75s($p75s)
  {
    $this->p75s = $p75s;
  }
  
  public function getP75s()
  {
    return $this->p75s;
  }
}


class_alias(TimeseriesPercentiles::class, 'Google_Service_ChromeUXReport_TimeseriesPercentiles');
