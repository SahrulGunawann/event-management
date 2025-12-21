<?php


namespace Google\Service\Walletobjects;

class GiftCardClassAddMessageResponse extends \Google\Model
{
  protected $resourceType = GiftCardClass::class;
  protected $resourceDataType = '';

  
  public function setResource(GiftCardClass $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GiftCardClassAddMessageResponse::class, 'Google_Service_Walletobjects_GiftCardClassAddMessageResponse');
