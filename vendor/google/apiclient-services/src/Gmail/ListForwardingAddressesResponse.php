<?php


namespace Google\Service\Gmail;

class ListForwardingAddressesResponse extends \Google\Collection
{
  protected $collection_key = 'forwardingAddresses';
  protected $forwardingAddressesType = ForwardingAddress::class;
  protected $forwardingAddressesDataType = 'array';

  
  public function setForwardingAddresses($forwardingAddresses)
  {
    $this->forwardingAddresses = $forwardingAddresses;
  }
  
  public function getForwardingAddresses()
  {
    return $this->forwardingAddresses;
  }
}


class_alias(ListForwardingAddressesResponse::class, 'Google_Service_Gmail_ListForwardingAddressesResponse');
