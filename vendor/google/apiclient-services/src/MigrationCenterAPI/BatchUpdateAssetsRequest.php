<?php


namespace Google\Service\MigrationCenterAPI;

class BatchUpdateAssetsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateAssetRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(BatchUpdateAssetsRequest::class, 'Google_Service_MigrationCenterAPI_BatchUpdateAssetsRequest');
