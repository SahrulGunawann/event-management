<?php


namespace Google\Service\CloudSearch;

class ShareScope extends \Google\Model
{
  
  public $domain;
  
  public $scope;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(ShareScope::class, 'Google_Service_CloudSearch_ShareScope');
