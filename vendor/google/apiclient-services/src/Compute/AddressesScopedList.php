<?php


namespace Google\Service\Compute;

class AddressesScopedList extends \Google\Collection
{
  protected $collection_key = 'addresses';
  protected $addressesType = Address::class;
  protected $addressesDataType = 'array';
  protected $warningType = AddressesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setAddresses($addresses)
  {
    $this->addresses = $addresses;
  }
  
  public function getAddresses()
  {
    return $this->addresses;
  }
  
  public function setWarning(AddressesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(AddressesScopedList::class, 'Google_Service_Compute_AddressesScopedList');
