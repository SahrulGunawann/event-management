<?php


namespace Google\Service\Dataproc;

class SinkProgress extends \Google\Model
{
  
  public $description;
  
  public $metrics;
  
  public $numOutputRows;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setNumOutputRows($numOutputRows)
  {
    $this->numOutputRows = $numOutputRows;
  }
  
  public function getNumOutputRows()
  {
    return $this->numOutputRows;
  }
}


class_alias(SinkProgress::class, 'Google_Service_Dataproc_SinkProgress');
