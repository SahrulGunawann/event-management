<?php


namespace Google\Service\Walletobjects;

class LoyaltyClassAddMessageResponse extends \Google\Model
{
  protected $resourceType = LoyaltyClass::class;
  protected $resourceDataType = '';

  
  public function setResource(LoyaltyClass $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(LoyaltyClassAddMessageResponse::class, 'Google_Service_Walletobjects_LoyaltyClassAddMessageResponse');
