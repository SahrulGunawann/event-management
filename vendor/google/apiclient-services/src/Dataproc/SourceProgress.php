<?php


namespace Google\Service\Dataproc;

class SourceProgress extends \Google\Model
{
  
  public $description;
  
  public $endOffset;
  public $inputRowsPerSecond;
  
  public $latestOffset;
  
  public $metrics;
  
  public $numInputRows;
  public $processedRowsPerSecond;
  
  public $startOffset;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  public function setInputRowsPerSecond($inputRowsPerSecond)
  {
    $this->inputRowsPerSecond = $inputRowsPerSecond;
  }
  public function getInputRowsPerSecond()
  {
    return $this->inputRowsPerSecond;
  }
  
  public function setLatestOffset($latestOffset)
  {
    $this->latestOffset = $latestOffset;
  }
  
  public function getLatestOffset()
  {
    return $this->latestOffset;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setNumInputRows($numInputRows)
  {
    $this->numInputRows = $numInputRows;
  }
  
  public function getNumInputRows()
  {
    return $this->numInputRows;
  }
  public function setProcessedRowsPerSecond($processedRowsPerSecond)
  {
    $this->processedRowsPerSecond = $processedRowsPerSecond;
  }
  public function getProcessedRowsPerSecond()
  {
    return $this->processedRowsPerSecond;
  }
  
  public function setStartOffset($startOffset)
  {
    $this->startOffset = $startOffset;
  }
  
  public function getStartOffset()
  {
    return $this->startOffset;
  }
}


class_alias(SourceProgress::class, 'Google_Service_Dataproc_SourceProgress');
