<?php


namespace Google\Service\ServiceConsumerManagement;

class ExperimentalFeatures extends \Google\Model
{
  
  public $protobufPythonicTypesEnabled;
  
  public $restAsyncIoEnabled;
  
  public $unversionedPackageDisabled;

  
  public function setProtobufPythonicTypesEnabled($protobufPythonicTypesEnabled)
  {
    $this->protobufPythonicTypesEnabled = $protobufPythonicTypesEnabled;
  }
  
  public function getProtobufPythonicTypesEnabled()
  {
    return $this->protobufPythonicTypesEnabled;
  }
  
  public function setRestAsyncIoEnabled($restAsyncIoEnabled)
  {
    $this->restAsyncIoEnabled = $restAsyncIoEnabled;
  }
  
  public function getRestAsyncIoEnabled()
  {
    return $this->restAsyncIoEnabled;
  }
  
  public function setUnversionedPackageDisabled($unversionedPackageDisabled)
  {
    $this->unversionedPackageDisabled = $unversionedPackageDisabled;
  }
  
  public function getUnversionedPackageDisabled()
  {
    return $this->unversionedPackageDisabled;
  }
}


class_alias(ExperimentalFeatures::class, 'Google_Service_ServiceConsumerManagement_ExperimentalFeatures');
