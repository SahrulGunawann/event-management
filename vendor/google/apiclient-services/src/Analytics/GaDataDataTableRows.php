<?php


namespace Google\Service\Analytics;

class GaDataDataTableRows extends \Google\Collection
{
  protected $collection_key = 'c';
  protected $cType = GaDataDataTableRowsC::class;
  protected $cDataType = 'array';

  
  public function setC($c)
  {
    $this->c = $c;
  }
  
  public function getC()
  {
    return $this->c;
  }
}


class_alias(GaDataDataTableRows::class, 'Google_Service_Analytics_GaDataDataTableRows');
