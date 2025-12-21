<?php


namespace Google\Service\Datastream;

class StandardConnectionFormat extends \Google\Model
{
  
  public $directConnection;

  
  public function setDirectConnection($directConnection)
  {
    $this->directConnection = $directConnection;
  }
  
  public function getDirectConnection()
  {
    return $this->directConnection;
  }
}


class_alias(StandardConnectionFormat::class, 'Google_Service_Datastream_StandardConnectionFormat');
