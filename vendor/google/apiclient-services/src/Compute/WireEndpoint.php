<?php


namespace Google\Service\Compute;

class WireEndpoint extends \Google\Model
{
  
  public $interconnect;
  
  public $vlanTag;

  
  public function setInterconnect($interconnect)
  {
    $this->interconnect = $interconnect;
  }
  
  public function getInterconnect()
  {
    return $this->interconnect;
  }
  
  public function setVlanTag($vlanTag)
  {
    $this->vlanTag = $vlanTag;
  }
  
  public function getVlanTag()
  {
    return $this->vlanTag;
  }
}


class_alias(WireEndpoint::class, 'Google_Service_Compute_WireEndpoint');
