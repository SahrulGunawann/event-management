<?php


namespace Google\Service\Appengine;

class ListDomainMappingsResponse extends \Google\Collection
{
  protected $collection_key = 'domainMappings';
  protected $domainMappingsType = DomainMapping::class;
  protected $domainMappingsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDomainMappings($domainMappings)
  {
    $this->domainMappings = $domainMappings;
  }
  
  public function getDomainMappings()
  {
    return $this->domainMappings;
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


class_alias(ListDomainMappingsResponse::class, 'Google_Service_Appengine_ListDomainMappingsResponse');
