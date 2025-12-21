<?php


namespace Google\Service\Directory;

class Domains extends \Google\Collection
{
  protected $collection_key = 'domainAliases';
  
  public $creationTime;
  protected $domainAliasesType = DomainAlias::class;
  protected $domainAliasesDataType = 'array';
  
  public $domainName;
  
  public $etag;
  
  public $isPrimary;
  
  public $kind;
  
  public $verified;

  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDomainAliases($domainAliases)
  {
    $this->domainAliases = $domainAliases;
  }
  
  public function getDomainAliases()
  {
    return $this->domainAliases;
  }
  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIsPrimary($isPrimary)
  {
    $this->isPrimary = $isPrimary;
  }
  
  public function getIsPrimary()
  {
    return $this->isPrimary;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setVerified($verified)
  {
    $this->verified = $verified;
  }
  
  public function getVerified()
  {
    return $this->verified;
  }
}


class_alias(Domains::class, 'Google_Service_Directory_Domains');
