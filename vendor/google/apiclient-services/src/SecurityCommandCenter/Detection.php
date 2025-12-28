<?php


namespace Google\Service\SecurityCommandCenter;

class Detection extends \Google\Model
{
  
  public $binary;
  
  public $percentPagesMatched;

  
  public function setBinary($binary)
  {
    $this->binary = $binary;
  }
  
  public function getBinary()
  {
    return $this->binary;
  }
  public function setPercentPagesMatched($percentPagesMatched)
  {
    $this->percentPagesMatched = $percentPagesMatched;
  }
  public function getPercentPagesMatched()
  {
    return $this->percentPagesMatched;
  }
}


class_alias(Detection::class, 'Google_Service_SecurityCommandCenter_Detection');
