<?php


namespace Google\Service\ServiceUsage;

class ServiceValue extends \Google\Collection
{
  protected $collection_key = 'tos';
  
  public $dnsAddress;
  
  public $name;
  
  public $pricingLink;
  protected $tosType = TermsOfService::class;
  protected $tosDataType = 'array';

  
  public function setDnsAddress($dnsAddress)
  {
    $this->dnsAddress = $dnsAddress;
  }
  
  public function getDnsAddress()
  {
    return $this->dnsAddress;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPricingLink($pricingLink)
  {
    $this->pricingLink = $pricingLink;
  }
  
  public function getPricingLink()
  {
    return $this->pricingLink;
  }
  
  public function setTos($tos)
  {
    $this->tos = $tos;
  }
  
  public function getTos()
  {
    return $this->tos;
  }
}


class_alias(ServiceValue::class, 'Google_Service_ServiceUsage_ServiceValue');
