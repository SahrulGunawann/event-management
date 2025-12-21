<?php


namespace Google\Service\Dns;

class PolicyDns64ConfigScope extends \Google\Model
{
  
  public $allQueries;
  
  public $kind;

  
  public function setAllQueries($allQueries)
  {
    $this->allQueries = $allQueries;
  }
  
  public function getAllQueries()
  {
    return $this->allQueries;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(PolicyDns64ConfigScope::class, 'Google_Service_Dns_PolicyDns64ConfigScope');
