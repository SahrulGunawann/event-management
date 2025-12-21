<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1UsbPeripheralReport extends \Google\Collection
{
  protected $collection_key = 'categories';
  
  public $categories;
  
  public $classId;
  
  public $firmwareVersion;
  
  public $name;
  
  public $pid;
  
  public $subclassId;
  
  public $vendor;
  
  public $vid;

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setClassId($classId)
  {
    $this->classId = $classId;
  }
  
  public function getClassId()
  {
    return $this->classId;
  }
  
  public function setFirmwareVersion($firmwareVersion)
  {
    $this->firmwareVersion = $firmwareVersion;
  }
  
  public function getFirmwareVersion()
  {
    return $this->firmwareVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPid($pid)
  {
    $this->pid = $pid;
  }
  
  public function getPid()
  {
    return $this->pid;
  }
  
  public function setSubclassId($subclassId)
  {
    $this->subclassId = $subclassId;
  }
  
  public function getSubclassId()
  {
    return $this->subclassId;
  }
  
  public function setVendor($vendor)
  {
    $this->vendor = $vendor;
  }
  
  public function getVendor()
  {
    return $this->vendor;
  }
  
  public function setVid($vid)
  {
    $this->vid = $vid;
  }
  
  public function getVid()
  {
    return $this->vid;
  }
}


class_alias(GoogleChromeManagementV1UsbPeripheralReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1UsbPeripheralReport');
