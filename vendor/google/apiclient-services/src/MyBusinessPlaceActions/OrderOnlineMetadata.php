<?php


namespace Google\Service\MyBusinessPlaceActions;

class OrderOnlineMetadata extends \Google\Collection
{
  protected $collection_key = 'fulfillmentOption';
  protected $fulfillmentOptionType = FulfillmentOption::class;
  protected $fulfillmentOptionDataType = 'array';

  
  public function setFulfillmentOption($fulfillmentOption)
  {
    $this->fulfillmentOption = $fulfillmentOption;
  }
  
  public function getFulfillmentOption()
  {
    return $this->fulfillmentOption;
  }
}


class_alias(OrderOnlineMetadata::class, 'Google_Service_MyBusinessPlaceActions_OrderOnlineMetadata');
