<?php


namespace Google\Service\AnalyticsHub;

class LinkedResource extends \Google\Model
{
  
  public $linkedDataset;
  
  public $linkedPubsubSubscription;
  
  public $listing;

  
  public function setLinkedDataset($linkedDataset)
  {
    $this->linkedDataset = $linkedDataset;
  }
  
  public function getLinkedDataset()
  {
    return $this->linkedDataset;
  }
  
  public function setLinkedPubsubSubscription($linkedPubsubSubscription)
  {
    $this->linkedPubsubSubscription = $linkedPubsubSubscription;
  }
  
  public function getLinkedPubsubSubscription()
  {
    return $this->linkedPubsubSubscription;
  }
  
  public function setListing($listing)
  {
    $this->listing = $listing;
  }
  
  public function getListing()
  {
    return $this->listing;
  }
}


class_alias(LinkedResource::class, 'Google_Service_AnalyticsHub_LinkedResource');
