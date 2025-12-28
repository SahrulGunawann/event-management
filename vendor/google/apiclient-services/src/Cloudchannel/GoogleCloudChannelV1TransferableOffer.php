<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1TransferableOffer extends \Google\Model
{
  protected $offerType = GoogleCloudChannelV1Offer::class;
  protected $offerDataType = '';
  
  public $priceReferenceId;

  
  public function setOffer(GoogleCloudChannelV1Offer $offer)
  {
    $this->offer = $offer;
  }
  
  public function getOffer()
  {
    return $this->offer;
  }
  
  public function setPriceReferenceId($priceReferenceId)
  {
    $this->priceReferenceId = $priceReferenceId;
  }
  
  public function getPriceReferenceId()
  {
    return $this->priceReferenceId;
  }
}


class_alias(GoogleCloudChannelV1TransferableOffer::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1TransferableOffer');
