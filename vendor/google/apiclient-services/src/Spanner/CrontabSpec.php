<?php


namespace Google\Service\Spanner;

class CrontabSpec extends \Google\Model
{
  
  public $creationWindow;
  
  public $text;
  
  public $timeZone;

  
  public function setCreationWindow($creationWindow)
  {
    $this->creationWindow = $creationWindow;
  }
  
  public function getCreationWindow()
  {
    return $this->creationWindow;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(CrontabSpec::class, 'Google_Service_Spanner_CrontabSpec');
