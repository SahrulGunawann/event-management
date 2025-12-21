<?php


namespace Google\Service\Datastream;

class MysqlGtidPosition extends \Google\Model
{
  
  public $gtidSet;

  
  public function setGtidSet($gtidSet)
  {
    $this->gtidSet = $gtidSet;
  }
  
  public function getGtidSet()
  {
    return $this->gtidSet;
  }
}


class_alias(MysqlGtidPosition::class, 'Google_Service_Datastream_MysqlGtidPosition');
