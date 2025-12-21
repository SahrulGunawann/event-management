<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponse extends \Google\Collection
{
  protected $collection_key = 'listUpdateResponses';
  protected $listUpdateResponsesType = GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponseListUpdateResponse::class;
  protected $listUpdateResponsesDataType = 'array';
  
  public $minimumWaitDuration;

  
  public function setListUpdateResponses($listUpdateResponses)
  {
    $this->listUpdateResponses = $listUpdateResponses;
  }
  
  public function getListUpdateResponses()
  {
    return $this->listUpdateResponses;
  }
  
  public function setMinimumWaitDuration($minimumWaitDuration)
  {
    $this->minimumWaitDuration = $minimumWaitDuration;
  }
  
  public function getMinimumWaitDuration()
  {
    return $this->minimumWaitDuration;
  }
}


class_alias(GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponse');
