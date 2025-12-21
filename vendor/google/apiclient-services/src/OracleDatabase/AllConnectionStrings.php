<?php


namespace Google\Service\OracleDatabase;

class AllConnectionStrings extends \Google\Model
{
  
  public $high;
  
  public $low;
  
  public $medium;

  
  public function setHigh($high)
  {
    $this->high = $high;
  }
  
  public function getHigh()
  {
    return $this->high;
  }
  
  public function setLow($low)
  {
    $this->low = $low;
  }
  
  public function getLow()
  {
    return $this->low;
  }
  
  public function setMedium($medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
}


class_alias(AllConnectionStrings::class, 'Google_Service_OracleDatabase_AllConnectionStrings');
