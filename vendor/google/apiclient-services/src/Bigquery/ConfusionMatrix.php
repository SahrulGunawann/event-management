<?php


namespace Google\Service\Bigquery;

class ConfusionMatrix extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $confidenceThreshold;
  protected $rowsType = Row::class;
  protected $rowsDataType = 'array';

  public function setConfidenceThreshold($confidenceThreshold)
  {
    $this->confidenceThreshold = $confidenceThreshold;
  }
  public function getConfidenceThreshold()
  {
    return $this->confidenceThreshold;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(ConfusionMatrix::class, 'Google_Service_Bigquery_ConfusionMatrix');
