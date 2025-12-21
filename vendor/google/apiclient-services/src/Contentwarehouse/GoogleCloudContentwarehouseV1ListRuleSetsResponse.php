<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ListRuleSetsResponse extends \Google\Collection
{
  protected $collection_key = 'ruleSets';
  
  public $nextPageToken;
  protected $ruleSetsType = GoogleCloudContentwarehouseV1RuleSet::class;
  protected $ruleSetsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuleSets($ruleSets)
  {
    $this->ruleSets = $ruleSets;
  }
  
  public function getRuleSets()
  {
    return $this->ruleSets;
  }
}


class_alias(GoogleCloudContentwarehouseV1ListRuleSetsResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ListRuleSetsResponse');
