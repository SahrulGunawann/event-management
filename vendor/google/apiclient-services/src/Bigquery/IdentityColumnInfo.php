<?php


namespace Google\Service\Bigquery;

class IdentityColumnInfo extends \Google\Model
{
  
  public $generatedMode;
  
  public $increment;
  
  public $start;

  
  public function setGeneratedMode($generatedMode)
  {
    $this->generatedMode = $generatedMode;
  }
  
  public function getGeneratedMode()
  {
    return $this->generatedMode;
  }
  
  public function setIncrement($increment)
  {
    $this->increment = $increment;
  }
  
  public function getIncrement()
  {
    return $this->increment;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(IdentityColumnInfo::class, 'Google_Service_Bigquery_IdentityColumnInfo');
