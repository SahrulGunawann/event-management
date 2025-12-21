<?php


namespace Google\Service\Dns;

class PolicyDns64Config extends \Google\Model
{
  
  public $kind;
  protected $scopeType = PolicyDns64ConfigScope::class;
  protected $scopeDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setScope(PolicyDns64ConfigScope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(PolicyDns64Config::class, 'Google_Service_Dns_PolicyDns64Config');
