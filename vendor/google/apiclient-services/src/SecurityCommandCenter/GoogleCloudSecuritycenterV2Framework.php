<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Framework extends \Google\Collection
{
  
  public const TYPE_FRAMEWORK_TYPE_UNSPECIFIED = 'FRAMEWORK_TYPE_UNSPECIFIED';
  
  public const TYPE_FRAMEWORK_TYPE_BUILT_IN = 'FRAMEWORK_TYPE_BUILT_IN';
  
  public const TYPE_FRAMEWORK_TYPE_CUSTOM = 'FRAMEWORK_TYPE_CUSTOM';
  protected $collection_key = 'controls';
  
  public $category;
  protected $controlsType = GoogleCloudSecuritycenterV2Control::class;
  protected $controlsDataType = 'array';
  
  public $displayName;
  
  public $name;
  
  public $type;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setControls($controls)
  {
    $this->controls = $controls;
  }
  
  public function getControls()
  {
    return $this->controls;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudSecuritycenterV2Framework::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Framework');
