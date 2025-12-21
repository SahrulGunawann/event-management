<?php


namespace Google\Service\Safebrowsing;

class ListThreatListsResponse extends \Google\Collection
{
  protected $collection_key = 'threatLists';
  protected $threatListsType = ThreatListDescriptor::class;
  protected $threatListsDataType = 'array';
  public $threatLists;

  
  public function setThreatLists($threatLists)
  {
    $this->threatLists = $threatLists;
  }
  
  public function getThreatLists()
  {
    return $this->threatLists;
  }
}


class_alias(ListThreatListsResponse::class, 'Google_Service_Safebrowsing_ListThreatListsResponse');
