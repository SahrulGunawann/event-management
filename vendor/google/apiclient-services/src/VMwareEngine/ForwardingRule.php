<?php


namespace Google\Service\VMwareEngine;

class ForwardingRule extends \Google\Collection
{
  protected $collection_key = 'nameServers';
  
  public $domain;
  
  public $nameServers;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setNameServers($nameServers)
  {
    $this->nameServers = $nameServers;
  }
  
  public function getNameServers()
  {
    return $this->nameServers;
  }
}


class_alias(ForwardingRule::class, 'Google_Service_VMwareEngine_ForwardingRule');
