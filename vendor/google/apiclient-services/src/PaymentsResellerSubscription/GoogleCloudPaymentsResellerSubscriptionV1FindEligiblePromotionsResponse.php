<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1FindEligiblePromotionsResponse extends \Google\Collection
{
  protected $collection_key = 'promotions';
  
  public $nextPageToken;
  protected $promotionsType = GoogleCloudPaymentsResellerSubscriptionV1Promotion::class;
  protected $promotionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPromotions($promotions)
  {
    $this->promotions = $promotions;
  }
  
  public function getPromotions()
  {
    return $this->promotions;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1FindEligiblePromotionsResponse::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1FindEligiblePromotionsResponse');
