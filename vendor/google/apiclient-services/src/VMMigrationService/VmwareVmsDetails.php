<?php


namespace Google\Service\VMMigrationService;

class VmwareVmsDetails extends \Google\Collection
{
  protected $collection_key = 'details';
  protected $detailsType = VmwareVmDetails::class;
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


class_alias(VmwareVmsDetails::class, 'Google_Service_VMMigrationService_VmwareVmsDetails');
