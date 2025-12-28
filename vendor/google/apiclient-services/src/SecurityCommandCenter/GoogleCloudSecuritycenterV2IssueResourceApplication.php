<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueResourceApplication extends \Google\Model
{
  protected $attributesType = GoogleCloudSecuritycenterV2IssueResourceApplicationAttributes::class;
  protected $attributesDataType = '';
  
  public $name;

  
  public function setAttributes(GoogleCloudSecuritycenterV2IssueResourceApplicationAttributes $attributes)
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


class_alias(GoogleCloudSecuritycenterV2IssueResourceApplication::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueResourceApplication');
