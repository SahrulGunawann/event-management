<?php


namespace Google\Service\PlayIntegrity;

class WriteDates extends \Google\Model
{
  
  public $yyyymmFirst;
  
  public $yyyymmSecond;
  
  public $yyyymmThird;

  
  public function setYyyymmFirst($yyyymmFirst)
  {
    $this->yyyymmFirst = $yyyymmFirst;
  }
  
  public function getYyyymmFirst()
  {
    return $this->yyyymmFirst;
  }
  
  public function setYyyymmSecond($yyyymmSecond)
  {
    $this->yyyymmSecond = $yyyymmSecond;
  }
  
  public function getYyyymmSecond()
  {
    return $this->yyyymmSecond;
  }
  
  public function setYyyymmThird($yyyymmThird)
  {
    $this->yyyymmThird = $yyyymmThird;
  }
  
  public function getYyyymmThird()
  {
    return $this->yyyymmThird;
  }
}


class_alias(WriteDates::class, 'Google_Service_PlayIntegrity_WriteDates');
