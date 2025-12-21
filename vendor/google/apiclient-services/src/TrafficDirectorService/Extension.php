<?php


namespace Google\Service\TrafficDirectorService;

class Extension extends \Google\Collection
{
  protected $collection_key = 'typeUrls';
  
  public $category;
  
  public $disabled;
  
  public $name;
  
  public $typeDescriptor;
  
  public $typeUrls;
  protected $versionType = BuildVersion::class;
  protected $versionDataType = '';

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTypeDescriptor($typeDescriptor)
  {
    $this->typeDescriptor = $typeDescriptor;
  }
  
  public function getTypeDescriptor()
  {
    return $this->typeDescriptor;
  }
  
  public function setTypeUrls($typeUrls)
  {
    $this->typeUrls = $typeUrls;
  }
  
  public function getTypeUrls()
  {
    return $this->typeUrls;
  }
  
  public function setVersion(BuildVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Extension::class, 'Google_Service_TrafficDirectorService_Extension');
