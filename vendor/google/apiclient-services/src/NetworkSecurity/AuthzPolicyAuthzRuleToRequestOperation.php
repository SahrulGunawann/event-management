<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleToRequestOperation extends \Google\Collection
{
  protected $collection_key = 'paths';
  protected $headerSetType = AuthzPolicyAuthzRuleToRequestOperationHeaderSet::class;
  protected $headerSetDataType = '';
  protected $hostsType = AuthzPolicyAuthzRuleStringMatch::class;
  protected $hostsDataType = 'array';
  
  public $methods;
  protected $pathsType = AuthzPolicyAuthzRuleStringMatch::class;
  protected $pathsDataType = 'array';

  
  public function setHeaderSet(AuthzPolicyAuthzRuleToRequestOperationHeaderSet $headerSet)
  {
    $this->headerSet = $headerSet;
  }
  
  public function getHeaderSet()
  {
    return $this->headerSet;
  }
  
  public function setHosts($hosts)
  {
    $this->hosts = $hosts;
  }
  
  public function getHosts()
  {
    return $this->hosts;
  }
  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
  
  public function setPaths($paths)
  {
    $this->paths = $paths;
  }
  
  public function getPaths()
  {
    return $this->paths;
  }
}


class_alias(AuthzPolicyAuthzRuleToRequestOperation::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleToRequestOperation');
