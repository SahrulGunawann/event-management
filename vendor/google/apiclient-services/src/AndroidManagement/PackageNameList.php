<?php


namespace Google\Service\AndroidManagement;

class PackageNameList extends \Google\Collection
{
  protected $collection_key = 'packageNames';
  
  public $packageNames;

  
  public function setPackageNames($packageNames)
  {
    $this->packageNames = $packageNames;
  }
  
  public function getPackageNames()
  {
    return $this->packageNames;
  }
}


class_alias(PackageNameList::class, 'Google_Service_AndroidManagement_PackageNameList');
