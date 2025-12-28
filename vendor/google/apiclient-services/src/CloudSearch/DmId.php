<?php


namespace Google\Service\CloudSearch;

class DmId extends \Google\Model
{
  
  public $dmId;

  
  public function setDmId($dmId)
  {
    $this->dmId = $dmId;
  }
  
  public function getDmId()
  {
    return $this->dmId;
  }
}


class_alias(DmId::class, 'Google_Service_CloudSearch_DmId');
