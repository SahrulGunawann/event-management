<?php


namespace Google\Service\Datastream;

class SqlServerLsnPosition extends \Google\Model
{
  
  public $lsn;

  
  public function setLsn($lsn)
  {
    $this->lsn = $lsn;
  }
  
  public function getLsn()
  {
    return $this->lsn;
  }
}


class_alias(SqlServerLsnPosition::class, 'Google_Service_Datastream_SqlServerLsnPosition');
