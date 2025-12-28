<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Allowed extends \Google\Collection
{
  protected $collection_key = 'ipRules';
  protected $ipRulesType = GoogleCloudSecuritycenterV2IpRule::class;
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


class_alias(GoogleCloudSecuritycenterV2Allowed::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Allowed');
