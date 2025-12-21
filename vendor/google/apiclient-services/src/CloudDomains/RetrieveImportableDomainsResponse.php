<?php


namespace Google\Service\CloudDomains;

class RetrieveImportableDomainsResponse extends \Google\Collection
{
  protected $collection_key = 'domains';
  protected $domainsType = Domain::class;
  protected $domainsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(RetrieveImportableDomainsResponse::class, 'Google_Service_CloudDomains_RetrieveImportableDomainsResponse');
