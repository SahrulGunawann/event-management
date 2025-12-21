<?php


namespace Google\Service\ServiceUsage;

class DisableServiceRequest extends \Google\Model
{
  
  public const CHECK_IF_SERVICE_HAS_USAGE_CHECK_IF_SERVICE_HAS_USAGE_UNSPECIFIED = 'CHECK_IF_SERVICE_HAS_USAGE_UNSPECIFIED';
  
  public const CHECK_IF_SERVICE_HAS_USAGE_SKIP = 'SKIP';
  
  public const CHECK_IF_SERVICE_HAS_USAGE_CHECK = 'CHECK';
  
  public $checkIfServiceHasUsage;
  
  public $disableDependentServices;

  
  public function setCheckIfServiceHasUsage($checkIfServiceHasUsage)
  {
    $this->checkIfServiceHasUsage = $checkIfServiceHasUsage;
  }
  
  public function getCheckIfServiceHasUsage()
  {
    return $this->checkIfServiceHasUsage;
  }
  
  public function setDisableDependentServices($disableDependentServices)
  {
    $this->disableDependentServices = $disableDependentServices;
  }
  
  public function getDisableDependentServices()
  {
    return $this->disableDependentServices;
  }
}


class_alias(DisableServiceRequest::class, 'Google_Service_ServiceUsage_DisableServiceRequest');
