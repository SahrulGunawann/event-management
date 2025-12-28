<?php


namespace Google\Service\AndroidManagement;

class Eid extends \Google\Model
{
  
  public $eid;

  
  public function setEid($eid)
  {
    $this->eid = $eid;
  }
  
  public function getEid()
  {
    return $this->eid;
  }
}


class_alias(Eid::class, 'Google_Service_AndroidManagement_Eid');
