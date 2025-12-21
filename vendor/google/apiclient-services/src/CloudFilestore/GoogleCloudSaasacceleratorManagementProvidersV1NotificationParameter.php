<?php


namespace Google\Service\CloudFilestore;

class GoogleCloudSaasacceleratorManagementProvidersV1NotificationParameter extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudSaasacceleratorManagementProvidersV1NotificationParameter::class, 'Google_Service_CloudFilestore_GoogleCloudSaasacceleratorManagementProvidersV1NotificationParameter');
