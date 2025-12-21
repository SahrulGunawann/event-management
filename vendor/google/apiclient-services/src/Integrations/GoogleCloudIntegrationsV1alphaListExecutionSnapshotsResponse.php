<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListExecutionSnapshotsResponse extends \Google\Collection
{
  protected $collection_key = 'executionSnapshots';
  protected $executionSnapshotsType = EnterpriseCrmEventbusProtoEventExecutionSnapshot::class;
  protected $executionSnapshotsDataType = 'array';
  public $executionSnapshots;
  
  public $nextPageToken;

  
  public function setExecutionSnapshots($executionSnapshots)
  {
    $this->executionSnapshots = $executionSnapshots;
  }
  
  public function getExecutionSnapshots()
  {
    return $this->executionSnapshots;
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


class_alias(GoogleCloudIntegrationsV1alphaListExecutionSnapshotsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListExecutionSnapshotsResponse');
