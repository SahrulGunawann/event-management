<?php


namespace Google\Service\Directory;

class Domains2 extends \Google\Collection
{
  protected $collection_key = 'domains';
  protected $domainsType = Domains::class;
  protected $domainsDataType = 'array';
  
  public $etag;
  
  public $kind;

  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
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


class_alias(Domains2::class, 'Google_Service_Directory_Domains2');
