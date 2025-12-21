<?php


namespace Google\Service\Compute;

class WireGroupEndpointInterconnect extends \Google\Collection
{
  protected $collection_key = 'vlanTags';
  
  public $interconnect;
  
  public $vlanTags;

  
  public function setInterconnect($interconnect)
  {
    $this->interconnect = $interconnect;
  }
  
  public function getInterconnect()
  {
    return $this->interconnect;
  }
  
  public function setVlanTags($vlanTags)
  {
    $this->vlanTags = $vlanTags;
  }
  
  public function getVlanTags()
  {
    return $this->vlanTags;
  }
}


class_alias(WireGroupEndpointInterconnect::class, 'Google_Service_Compute_WireGroupEndpointInterconnect');
