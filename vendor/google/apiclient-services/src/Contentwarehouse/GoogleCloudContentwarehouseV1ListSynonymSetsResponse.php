<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ListSynonymSetsResponse extends \Google\Collection
{
  protected $collection_key = 'synonymSets';
  
  public $nextPageToken;
  protected $synonymSetsType = GoogleCloudContentwarehouseV1SynonymSet::class;
  protected $synonymSetsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSynonymSets($synonymSets)
  {
    $this->synonymSets = $synonymSets;
  }
  
  public function getSynonymSets()
  {
    return $this->synonymSets;
  }
}


class_alias(GoogleCloudContentwarehouseV1ListSynonymSetsResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ListSynonymSetsResponse');
