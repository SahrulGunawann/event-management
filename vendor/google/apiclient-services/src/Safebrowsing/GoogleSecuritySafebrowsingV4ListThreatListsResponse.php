<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4ListThreatListsResponse extends \Google\Collection
{
  protected $collection_key = 'threatLists';
  protected $threatListsType = GoogleSecuritySafebrowsingV4ThreatListDescriptor::class;
  protected $threatListsDataType = 'array';

  
  public function setThreatLists($threatLists)
  {
    $this->threatLists = $threatLists;
  }
  
  public function getThreatLists()
  {
    return $this->threatLists;
  }
}


class_alias(GoogleSecuritySafebrowsingV4ListThreatListsResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4ListThreatListsResponse');
