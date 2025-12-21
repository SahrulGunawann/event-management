<?php


namespace Google\Service\AndroidManagement;

class RemovePolicyApplicationsRequest extends \Google\Collection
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


class_alias(RemovePolicyApplicationsRequest::class, 'Google_Service_AndroidManagement_RemovePolicyApplicationsRequest');
