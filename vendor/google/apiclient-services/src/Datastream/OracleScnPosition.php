<?php


namespace Google\Service\Datastream;

class OracleScnPosition extends \Google\Model
{
  
  public $scn;

  
  public function setScn($scn)
  {
    $this->scn = $scn;
  }
  
  public function getScn()
  {
    return $this->scn;
  }
}


class_alias(OracleScnPosition::class, 'Google_Service_Datastream_OracleScnPosition');
