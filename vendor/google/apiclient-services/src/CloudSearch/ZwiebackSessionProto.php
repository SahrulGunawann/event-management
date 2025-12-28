<?php


namespace Google\Service\CloudSearch;

class ZwiebackSessionProto extends \Google\Model
{
  
  public $zwiebackSessionId;

  
  public function setZwiebackSessionId($zwiebackSessionId)
  {
    $this->zwiebackSessionId = $zwiebackSessionId;
  }
  
  public function getZwiebackSessionId()
  {
    return $this->zwiebackSessionId;
  }
}


class_alias(ZwiebackSessionProto::class, 'Google_Service_CloudSearch_ZwiebackSessionProto');
