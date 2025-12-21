<?php


namespace Google\Service\TPU;

class GetGuestAttributesResponse extends \Google\Collection
{
  protected $collection_key = 'guestAttributes';
  protected $guestAttributesType = GuestAttributes::class;
  protected $guestAttributesDataType = 'array';

  
  public function setGuestAttributes($guestAttributes)
  {
    $this->guestAttributes = $guestAttributes;
  }
  
  public function getGuestAttributes()
  {
    return $this->guestAttributes;
  }
}


class_alias(GetGuestAttributesResponse::class, 'Google_Service_TPU_GetGuestAttributesResponse');
