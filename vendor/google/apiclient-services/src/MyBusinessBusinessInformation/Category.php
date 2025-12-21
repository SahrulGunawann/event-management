<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Category extends \Google\Collection
{
  protected $collection_key = 'serviceTypes';
  
  public $displayName;
  protected $moreHoursTypesType = MoreHoursType::class;
  protected $moreHoursTypesDataType = 'array';
  
  public $name;
  protected $serviceTypesType = ServiceType::class;
  protected $serviceTypesDataType = 'array';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMoreHoursTypes($moreHoursTypes)
  {
    $this->moreHoursTypes = $moreHoursTypes;
  }
  
  public function getMoreHoursTypes()
  {
    return $this->moreHoursTypes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceTypes($serviceTypes)
  {
    $this->serviceTypes = $serviceTypes;
  }
  
  public function getServiceTypes()
  {
    return $this->serviceTypes;
  }
}


class_alias(Category::class, 'Google_Service_MyBusinessBusinessInformation_Category');
