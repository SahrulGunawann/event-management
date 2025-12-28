<?php


namespace Google\Service\Spanner;

class MetricMatrix extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $rowsType = MetricMatrixRow::class;
  protected $rowsDataType = 'array';

  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(MetricMatrix::class, 'Google_Service_Spanner_MetricMatrix');
