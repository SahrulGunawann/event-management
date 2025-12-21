<?php


namespace Google\Service\SecurityCommandCenter;

class Allowed extends \Google\Collection
{
  protected $collection_key = 'ipRules';
  protected $ipRulesType = IpRule::class;
  protected $ipRulesDataType = 'array';

  
  public function setIpRules($ipRules)
  {
    $this->ipRules = $ipRules;
  }
  
  public function getIpRules()
  {
    return $this->ipRules;
  }
}


class_alias(Allowed::class, 'Google_Service_SecurityCommandCenter_Allowed');
