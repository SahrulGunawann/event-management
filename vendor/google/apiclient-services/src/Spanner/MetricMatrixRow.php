<?php


namespace Google\Service\Spanner;

class MetricMatrixRow extends \Google\Collection
{
  protected $collection_key = 'cols';
  
  public $cols;

  
  public function setCols($cols)
  {
    $this->cols = $cols;
  }
  
  public function getCols()
  {
    return $this->cols;
  }
}


class_alias(MetricMatrixRow::class, 'Google_Service_Spanner_MetricMatrixRow');
