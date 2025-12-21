<?php


namespace Google\Service\AndroidProvisioningPartner;

class UpdateDeviceMetadataInBatchRequest extends \Google\Collection
{
  protected $collection_key = 'updates';
  protected $updatesType = UpdateMetadataArguments::class;
  protected $updatesDataType = 'array';

  
  public function setUpdates($updates)
  {
    $this->updates = $updates;
  }
  
  public function getUpdates()
  {
    return $this->updates;
  }
}


class_alias(UpdateDeviceMetadataInBatchRequest::class, 'Google_Service_AndroidProvisioningPartner_UpdateDeviceMetadataInBatchRequest');
