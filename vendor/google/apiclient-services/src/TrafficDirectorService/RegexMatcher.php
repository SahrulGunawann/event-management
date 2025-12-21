<?php


namespace Google\Service\TrafficDirectorService;

class RegexMatcher extends \Google\Model
{
  protected $googleRe2Type = GoogleRE2::class;
  protected $googleRe2DataType = '';
  
  public $regex;

  
  public function setGoogleRe2(GoogleRE2 $googleRe2)
  {
    $this->googleRe2 = $googleRe2;
  }
  
  public function getGoogleRe2()
  {
    return $this->googleRe2;
  }
  
  public function setRegex($regex)
  {
    $this->regex = $regex;
  }
  
  public function getRegex()
  {
    return $this->regex;
  }
}


class_alias(RegexMatcher::class, 'Google_Service_TrafficDirectorService_RegexMatcher');
