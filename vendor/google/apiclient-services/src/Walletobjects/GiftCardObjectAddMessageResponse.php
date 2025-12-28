<?php


namespace Google\Service\Walletobjects;

class GiftCardObjectAddMessageResponse extends \Google\Model
{
  protected $resourceType = GiftCardObject::class;
  protected $resourceDataType = '';

  
  public function setResource(GiftCardObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GiftCardObjectAddMessageResponse::class, 'Google_Service_Walletobjects_GiftCardObjectAddMessageResponse');
