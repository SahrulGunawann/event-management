<?php


namespace Google\Service\VMMigrationService;

class SourceStorageResource extends \Google\Model
{
  protected $awsDiskDetailsType = AwsSourceDiskDetails::class;
  protected $awsDiskDetailsDataType = '';

  
  public function setAwsDiskDetails(AwsSourceDiskDetails $awsDiskDetails)
  {
    $this->awsDiskDetails = $awsDiskDetails;
  }
  
  public function getAwsDiskDetails()
  {
    return $this->awsDiskDetails;
  }
}


class_alias(SourceStorageResource::class, 'Google_Service_VMMigrationService_SourceStorageResource');
