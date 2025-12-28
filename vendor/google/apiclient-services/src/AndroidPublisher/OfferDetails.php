<?php


namespace Google\Service\AndroidPublisher;

class OfferDetails extends \Google\Collection
{
  protected $collection_key = 'offerTags';
  
  public $basePlanId;
  
  public $offerId;
  
  public $offerTags;

  
  public function setBasePlanId($basePlanId)
  {
    $this->basePlanId = $basePlanId;
  }
  
  public function getBasePlanId()
  {
    return $this->basePlanId;
  }
  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setOfferTags($offerTags)
  {
    $this->offerTags = $offerTags;
  }
  
  public function getOfferTags()
  {
    return $this->offerTags;
  }
}


class_alias(OfferDetails::class, 'Google_Service_AndroidPublisher_OfferDetails');
