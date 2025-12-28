<?php


namespace Google\Service\Directory;

class DomainAliases extends \Google\Collection
{
  protected $collection_key = 'domainAliases';
  protected $domainAliasesType = DomainAlias::class;
  protected $domainAliasesDataType = 'array';
  
  public $etag;
  
  public $kind;

  
  public function setDomainAliases($domainAliases)
  {
    $this->domainAliases = $domainAliases;
  }
  
  public function getDomainAliases()
  {
    return $this->domainAliases;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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


class_alias(DomainAliases::class, 'Google_Service_Directory_DomainAliases');
