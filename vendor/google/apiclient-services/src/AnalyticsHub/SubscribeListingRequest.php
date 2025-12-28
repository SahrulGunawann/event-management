<?php


namespace Google\Service\AnalyticsHub;

class SubscribeListingRequest extends \Google\Model
{
  protected $destinationDatasetType = DestinationDataset::class;
  protected $destinationDatasetDataType = '';
  protected $destinationPubsubSubscriptionType = DestinationPubSubSubscription::class;
  protected $destinationPubsubSubscriptionDataType = '';

  
  public function setDestinationDataset(DestinationDataset $destinationDataset)
  {
    $this->destinationDataset = $destinationDataset;
  }
  
  public function getDestinationDataset()
  {
    return $this->destinationDataset;
  }
  
  public function setDestinationPubsubSubscription(DestinationPubSubSubscription $destinationPubsubSubscription)
  {
    $this->destinationPubsubSubscription = $destinationPubsubSubscription;
  }
  
  public function getDestinationPubsubSubscription()
  {
    return $this->destinationPubsubSubscription;
  }
}


class_alias(SubscribeListingRequest::class, 'Google_Service_AnalyticsHub_SubscribeListingRequest');
