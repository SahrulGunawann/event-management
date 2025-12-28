<?php


namespace Google\Service\Walletobjects;

class OfferClassAddMessageResponse extends \Google\Model
{
  protected $resourceType = OfferClass::class;
  protected $resourceDataType = '';

  
  public function setResource(OfferClass $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(OfferClassAddMessageResponse::class, 'Google_Service_Walletobjects_OfferClassAddMessageResponse');
