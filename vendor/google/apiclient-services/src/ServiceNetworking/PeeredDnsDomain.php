<?php


namespace Google\Service\ServiceNetworking;

class PeeredDnsDomain extends \Google\Model
{
  
  public $dnsSuffix;
  
  public $name;

  
  public function setDnsSuffix($dnsSuffix)
  {
    $this->dnsSuffix = $dnsSuffix;
  }
  
  public function getDnsSuffix()
  {
    return $this->dnsSuffix;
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


class_alias(PeeredDnsDomain::class, 'Google_Service_ServiceNetworking_PeeredDnsDomain');
