<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequest extends \Google\Collection
{
  protected $collection_key = 'listUpdateRequests';
  protected $clientType = GoogleSecuritySafebrowsingV4ClientInfo::class;
  protected $clientDataType = '';
  protected $listUpdateRequestsType = GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequestListUpdateRequest::class;
  protected $listUpdateRequestsDataType = 'array';

  
  public function setClient(GoogleSecuritySafebrowsingV4ClientInfo $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setListUpdateRequests($listUpdateRequests)
  {
    $this->listUpdateRequests = $listUpdateRequests;
  }
  
  public function getListUpdateRequests()
  {
    return $this->listUpdateRequests;
  }
}


class_alias(GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequest::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequest');
