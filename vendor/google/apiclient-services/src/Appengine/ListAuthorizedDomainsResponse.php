<?php


namespace Google\Service\Appengine;

class ListAuthorizedDomainsResponse extends \Google\Collection
{
  protected $collection_key = 'domains';
  protected $domainsType = AuthorizedDomain::class;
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


class_alias(ListAuthorizedDomainsResponse::class, 'Google_Service_Appengine_ListAuthorizedDomainsResponse');
