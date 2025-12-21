<?php


namespace Google\Service\VMMigrationService;

class AwsVmsDetails extends \Google\Collection
{
  protected $collection_key = 'details';
  protected $detailsType = AwsVmDetails::class;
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


class_alias(AwsVmsDetails::class, 'Google_Service_VMMigrationService_AwsVmsDetails');
