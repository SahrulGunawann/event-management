<?php


namespace Google\Service\DisplayVideo;

class ListCustomBiddingAlgorithmsResponse extends \Google\Collection
{
  protected $collection_key = 'customBiddingAlgorithms';
  protected $customBiddingAlgorithmsType = CustomBiddingAlgorithm::class;
  protected $customBiddingAlgorithmsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomBiddingAlgorithms($customBiddingAlgorithms)
  {
    $this->customBiddingAlgorithms = $customBiddingAlgorithms;
  }
  
  public function getCustomBiddingAlgorithms()
  {
    return $this->customBiddingAlgorithms;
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


class_alias(ListCustomBiddingAlgorithmsResponse::class, 'Google_Service_DisplayVideo_ListCustomBiddingAlgorithmsResponse');
