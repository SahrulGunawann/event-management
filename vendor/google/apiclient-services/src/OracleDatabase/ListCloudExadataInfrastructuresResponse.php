<?php


namespace Google\Service\OracleDatabase;

class ListCloudExadataInfrastructuresResponse extends \Google\Collection
{
  protected $collection_key = 'cloudExadataInfrastructures';
  protected $cloudExadataInfrastructuresType = CloudExadataInfrastructure::class;
  protected $cloudExadataInfrastructuresDataType = 'array';
  
  public $nextPageToken;

  
  public function setCloudExadataInfrastructures($cloudExadataInfrastructures)
  {
    $this->cloudExadataInfrastructures = $cloudExadataInfrastructures;
  }
  
  public function getCloudExadataInfrastructures()
  {
    return $this->cloudExadataInfrastructures;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCloudExadataInfrastructuresResponse::class, 'Google_Service_OracleDatabase_ListCloudExadataInfrastructuresResponse');
