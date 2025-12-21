<?php


namespace Google\Service\TrafficDirectorService;

class ValueMatcher extends \Google\Model
{
  
  public $boolMatch;
  protected $doubleMatchType = DoubleMatcher::class;
  protected $doubleMatchDataType = '';
  protected $listMatchType = ListMatcher::class;
  protected $listMatchDataType = '';
  protected $nullMatchType = NullMatch::class;
  protected $nullMatchDataType = '';
  protected $orMatchType = OrMatcher::class;
  protected $orMatchDataType = '';
  
  public $presentMatch;
  protected $stringMatchType = StringMatcher::class;
  protected $stringMatchDataType = '';

  
  public function setBoolMatch($boolMatch)
  {
    $this->boolMatch = $boolMatch;
  }
  
  public function getBoolMatch()
  {
    return $this->boolMatch;
  }
  
  public function setDoubleMatch(DoubleMatcher $doubleMatch)
  {
    $this->doubleMatch = $doubleMatch;
  }
  
  public function getDoubleMatch()
  {
    return $this->doubleMatch;
  }
  
  public function setListMatch(ListMatcher $listMatch)
  {
    $this->listMatch = $listMatch;
  }
  
  public function getListMatch()
  {
    return $this->listMatch;
  }
  
  public function setNullMatch(NullMatch $nullMatch)
  {
    $this->nullMatch = $nullMatch;
  }
  
  public function getNullMatch()
  {
    return $this->nullMatch;
  }
  
  public function setOrMatch(OrMatcher $orMatch)
  {
    $this->orMatch = $orMatch;
  }
  
  public function getOrMatch()
  {
    return $this->orMatch;
  }
  
  public function setPresentMatch($presentMatch)
  {
    $this->presentMatch = $presentMatch;
  }
  
  public function getPresentMatch()
  {
    return $this->presentMatch;
  }
  
  public function setStringMatch(StringMatcher $stringMatch)
  {
    $this->stringMatch = $stringMatch;
  }
  
  public function getStringMatch()
  {
    return $this->stringMatch;
  }
}


class_alias(ValueMatcher::class, 'Google_Service_TrafficDirectorService_ValueMatcher');
