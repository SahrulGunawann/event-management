<?php


namespace Google\Service\SecurityCommandCenter;

class BigQueryDestination extends \Google\Model
{
  
  public $dataset;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
}


class_alias(BigQueryDestination::class, 'Google_Service_SecurityCommandCenter_BigQueryDestination');
