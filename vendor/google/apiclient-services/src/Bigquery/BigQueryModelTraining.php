<?php


namespace Google\Service\Bigquery;

class BigQueryModelTraining extends \Google\Model
{
  
  public $currentIteration;
  
  public $expectedTotalIterations;

  
  public function setCurrentIteration($currentIteration)
  {
    $this->currentIteration = $currentIteration;
  }
  
  public function getCurrentIteration()
  {
    return $this->currentIteration;
  }
  
  public function setExpectedTotalIterations($expectedTotalIterations)
  {
    $this->expectedTotalIterations = $expectedTotalIterations;
  }
  
  public function getExpectedTotalIterations()
  {
    return $this->expectedTotalIterations;
  }
}


class_alias(BigQueryModelTraining::class, 'Google_Service_Bigquery_BigQueryModelTraining');
