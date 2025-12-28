<?php


namespace Google\Service\MyBusinessVerifications;

class ServiceBusinessContext extends \Google\Model
{
  protected $addressType = PostalAddress::class;
  protected $addressDataType = '';

  
  public function setAddress(PostalAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
}


class_alias(ServiceBusinessContext::class, 'Google_Service_MyBusinessVerifications_ServiceBusinessContext');
