<?php


namespace Google\Service\Dfareporting;

class IngestionStatus extends \Google\Model
{
  
  public $numActiveRows;
  
  public $numRowsProcessed;
  
  public $numRowsTotal;
  
  public $numRowsWithErrors;
  
  public $numWarningsTotal;

  
  public function setNumActiveRows($numActiveRows)
  {
    $this->numActiveRows = $numActiveRows;
  }
  
  public function getNumActiveRows()
  {
    return $this->numActiveRows;
  }
  
  public function setNumRowsProcessed($numRowsProcessed)
  {
    $this->numRowsProcessed = $numRowsProcessed;
  }
  
  public function getNumRowsProcessed()
  {
    return $this->numRowsProcessed;
  }
  
  public function setNumRowsTotal($numRowsTotal)
  {
    $this->numRowsTotal = $numRowsTotal;
  }
  
  public function getNumRowsTotal()
  {
    return $this->numRowsTotal;
  }
  
  public function setNumRowsWithErrors($numRowsWithErrors)
  {
    $this->numRowsWithErrors = $numRowsWithErrors;
  }
  
  public function getNumRowsWithErrors()
  {
    return $this->numRowsWithErrors;
  }
  
  public function setNumWarningsTotal($numWarningsTotal)
  {
    $this->numWarningsTotal = $numWarningsTotal;
  }
  
  public function getNumWarningsTotal()
  {
    return $this->numWarningsTotal;
  }
}


class_alias(IngestionStatus::class, 'Google_Service_Dfareporting_IngestionStatus');
