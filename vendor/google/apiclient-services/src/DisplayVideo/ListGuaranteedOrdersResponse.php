<?php


namespace Google\Service\DisplayVideo;

class ListGuaranteedOrdersResponse extends \Google\Collection
{
  protected $collection_key = 'guaranteedOrders';
  protected $guaranteedOrdersType = GuaranteedOrder::class;
  protected $guaranteedOrdersDataType = 'array';
  
  public $nextPageToken;

  
  public function setGuaranteedOrders($guaranteedOrders)
  {
    $this->guaranteedOrders = $guaranteedOrders;
  }
  
  public function getGuaranteedOrders()
  {
    return $this->guaranteedOrders;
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


class_alias(ListGuaranteedOrdersResponse::class, 'Google_Service_DisplayVideo_ListGuaranteedOrdersResponse');
