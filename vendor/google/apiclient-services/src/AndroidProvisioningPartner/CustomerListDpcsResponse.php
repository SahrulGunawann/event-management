<?php


namespace Google\Service\AndroidProvisioningPartner;

class CustomerListDpcsResponse extends \Google\Collection
{
  protected $collection_key = 'dpcs';
  protected $dpcsType = Dpc::class;
  protected $dpcsDataType = 'array';

  
  public function setDpcs($dpcs)
  {
    $this->dpcs = $dpcs;
  }
  
  public function getDpcs()
  {
    return $this->dpcs;
  }
}


class_alias(CustomerListDpcsResponse::class, 'Google_Service_AndroidProvisioningPartner_CustomerListDpcsResponse');
