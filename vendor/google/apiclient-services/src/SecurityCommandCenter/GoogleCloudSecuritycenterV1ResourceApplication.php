<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1ResourceApplication extends \Google\Model
{
  protected $attributesType = GoogleCloudSecuritycenterV1ResourceApplicationAttributes::class;
  protected $attributesDataType = '';
  
  public $name;

  
  public function setAttributes(GoogleCloudSecuritycenterV1ResourceApplicationAttributes $attributes)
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


class_alias(GoogleCloudSecuritycenterV1ResourceApplication::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1ResourceApplication');
