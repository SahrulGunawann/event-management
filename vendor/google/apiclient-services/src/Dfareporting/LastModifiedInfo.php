<?php


namespace Google\Service\Dfareporting;

class LastModifiedInfo extends \Google\Model
{
  
  public $time;

  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(LastModifiedInfo::class, 'Google_Service_Dfareporting_LastModifiedInfo');
