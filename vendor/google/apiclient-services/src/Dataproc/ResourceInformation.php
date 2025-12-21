<?php


namespace Google\Service\Dataproc;

class ResourceInformation extends \Google\Collection
{
  protected $collection_key = 'addresses';
  
  public $addresses;
  
  public $name;

  
  public function setAddresses($addresses)
  {
    $this->addresses = $addresses;
  }
  
  public function getAddresses()
  {
    return $this->addresses;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ResourceInformation::class, 'Google_Service_Dataproc_ResourceInformation');
