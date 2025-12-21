<?php


namespace Google\Service\Spanner;

class HeartbeatRecord extends \Google\Model
{
  
  public $timestamp;

  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(HeartbeatRecord::class, 'Google_Service_Spanner_HeartbeatRecord');
