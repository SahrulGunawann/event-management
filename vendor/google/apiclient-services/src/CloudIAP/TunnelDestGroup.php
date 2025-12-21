<?php


namespace Google\Service\CloudIAP;

class TunnelDestGroup extends \Google\Collection
{
  protected $collection_key = 'fqdns';
  
  public $cidrs;
  
  public $fqdns;
  
  public $name;

  
  public function setCidrs($cidrs)
  {
    $this->cidrs = $cidrs;
  }
  
  public function getCidrs()
  {
    return $this->cidrs;
  }
  
  public function setFqdns($fqdns)
  {
    $this->fqdns = $fqdns;
  }
  
  public function getFqdns()
  {
    return $this->fqdns;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(TunnelDestGroup::class, 'Google_Service_CloudIAP_TunnelDestGroup');
