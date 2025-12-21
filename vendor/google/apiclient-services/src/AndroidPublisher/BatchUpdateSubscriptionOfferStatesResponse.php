<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateSubscriptionOfferStatesResponse extends \Google\Collection
{
  protected $collection_key = 'subscriptionOffers';
  protected $subscriptionOffersType = SubscriptionOffer::class;
  protected $subscriptionOffersDataType = 'array';

  
  public function setSubscriptionOffers($subscriptionOffers)
  {
    $this->subscriptionOffers = $subscriptionOffers;
  }
  
  public function getSubscriptionOffers()
  {
    return $this->subscriptionOffers;
  }
}


class_alias(BatchUpdateSubscriptionOfferStatesResponse::class, 'Google_Service_AndroidPublisher_BatchUpdateSubscriptionOfferStatesResponse');
