<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ResourceApplication extends \Google\Model
{
  protected $attributesType = GoogleCloudSecuritycenterV2ResourceApplicationAttributes::class;
  protected $attributesDataType = '';
  
  public $name;

  
  public function setAttributes(GoogleCloudSecuritycenterV2ResourceApplicationAttributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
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


class_alias(GoogleCloudSecuritycenterV2ResourceApplication::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ResourceApplication');
