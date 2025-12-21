<?php


namespace Google\Service\MyBusinessVerifications;

class Location extends \Google\Model
{
  protected $addressType = PostalAddress::class;
  protected $addressDataType = '';
  
  public $name;
  
  public $primaryCategoryId;
  
  public $primaryPhone;
  
  public $websiteUri;

  
  public function setAddress(PostalAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryCategoryId($primaryCategoryId)
  {
    $this->primaryCategoryId = $primaryCategoryId;
  }
  
  public function getPrimaryCategoryId()
  {
    return $this->primaryCategoryId;
  }
  
  public function setPrimaryPhone($primaryPhone)
  {
    $this->primaryPhone = $primaryPhone;
  }
  
  public function getPrimaryPhone()
  {
    return $this->primaryPhone;
  }
  
  public function setWebsiteUri($websiteUri)
  {
    $this->websiteUri = $websiteUri;
  }
  
  public function getWebsiteUri()
  {
    return $this->websiteUri;
  }
}


class_alias(Location::class, 'Google_Service_MyBusinessVerifications_Location');
