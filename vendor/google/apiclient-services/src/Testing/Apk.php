<?php


namespace Google\Service\Testing;

class Apk extends \Google\Model
{
  protected $locationType = FileReference::class;
  protected $locationDataType = '';
  
  public $packageName;

  
  public function setLocation(FileReference $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(Apk::class, 'Google_Service_Testing_Apk');
