<?php


namespace Google\Service\Walletobjects;

class OfferObjectAddMessageResponse extends \Google\Model
{
  protected $resourceType = OfferObject::class;
  protected $resourceDataType = '';

  
  public function setResource(OfferObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(OfferObjectAddMessageResponse::class, 'Google_Service_Walletobjects_OfferObjectAddMessageResponse');
