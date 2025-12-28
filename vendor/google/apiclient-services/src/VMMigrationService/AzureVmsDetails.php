<?php


namespace Google\Service\VMMigrationService;

class AzureVmsDetails extends \Google\Collection
{
  protected $collection_key = 'details';
  protected $detailsType = AzureVmDetails::class;
  protected $detailsDataType = 'array';

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
}


class_alias(AzureVmsDetails::class, 'Google_Service_VMMigrationService_AzureVmsDetails');
