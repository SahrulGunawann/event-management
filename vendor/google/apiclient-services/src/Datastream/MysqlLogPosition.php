<?php


namespace Google\Service\Datastream;

class MysqlLogPosition extends \Google\Model
{
  
  public $logFile;
  
  public $logPosition;

  
  public function setLogFile($logFile)
  {
    $this->logFile = $logFile;
  }
  
  public function getLogFile()
  {
    return $this->logFile;
  }
  
  public function setLogPosition($logPosition)
  {
    $this->logPosition = $logPosition;
  }
  
  public function getLogPosition()
  {
    return $this->logPosition;
  }
}


class_alias(MysqlLogPosition::class, 'Google_Service_Datastream_MysqlLogPosition');
