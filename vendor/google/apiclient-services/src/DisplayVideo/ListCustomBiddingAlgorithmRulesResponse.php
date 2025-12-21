<?php


namespace Google\Service\DisplayVideo;

class ListCustomBiddingAlgorithmRulesResponse extends \Google\Collection
{
  protected $collection_key = 'customBiddingRules';
  protected $customBiddingRulesType = CustomBiddingAlgorithmRules::class;
  protected $customBiddingRulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomBiddingRules($customBiddingRules)
  {
    $this->customBiddingRules = $customBiddingRules;
  }
  
  public function getCustomBiddingRules()
  {
    return $this->customBiddingRules;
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


class_alias(ListCustomBiddingAlgorithmRulesResponse::class, 'Google_Service_DisplayVideo_ListCustomBiddingAlgorithmRulesResponse');
