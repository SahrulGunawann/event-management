<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleFromRequestSource extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $ipBlocksType = AuthzPolicyAuthzRuleIpBlock::class;
  protected $ipBlocksDataType = 'array';
  protected $principalsType = AuthzPolicyAuthzRulePrincipal::class;
  protected $principalsDataType = 'array';
  protected $resourcesType = AuthzPolicyAuthzRuleRequestResource::class;
  protected $resourcesDataType = 'array';

  
  public function setIpBlocks($ipBlocks)
  {
    $this->ipBlocks = $ipBlocks;
  }
  
  public function getIpBlocks()
  {
    return $this->ipBlocks;
  }
  
  public function setPrincipals($principals)
  {
    $this->principals = $principals;
  }
  
  public function getPrincipals()
  {
    return $this->principals;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(AuthzPolicyAuthzRuleFromRequestSource::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleFromRequestSource');
