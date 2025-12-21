<?php


namespace Google\Service\PlayIntegrity;

class Values extends \Google\Model
{
  
  public $bitFirst;
  
  public $bitSecond;
  
  public $bitThird;

  
  public function setBitFirst($bitFirst)
  {
    $this->bitFirst = $bitFirst;
  }
  
  public function getBitFirst()
  {
    return $this->bitFirst;
  }
  
  public function setBitSecond($bitSecond)
  {
    $this->bitSecond = $bitSecond;
  }
  
  public function getBitSecond()
  {
    return $this->bitSecond;
  }
  
  public function setBitThird($bitThird)
  {
    $this->bitThird = $bitThird;
  }
  
  public function getBitThird()
  {
    return $this->bitThird;
  }
}


class_alias(Values::class, 'Google_Service_PlayIntegrity_Values');
