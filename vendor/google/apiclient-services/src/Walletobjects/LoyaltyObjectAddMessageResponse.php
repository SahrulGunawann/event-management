<?php


namespace Google\Service\Walletobjects;

class LoyaltyObjectAddMessageResponse extends \Google\Model
{
  protected $resourceType = LoyaltyObject::class;
  protected $resourceDataType = '';

  
  public function setResource(LoyaltyObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(LoyaltyObjectAddMessageResponse::class, 'Google_Service_Walletobjects_LoyaltyObjectAddMessageResponse');
