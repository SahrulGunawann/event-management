<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectionsV1ResolveAppConnectionsResponseAppConnectionDetails extends \Google\Collection
{
  protected $collection_key = 'recentMigVms';
  protected $appConnectionType = GoogleCloudBeyondcorpAppconnectionsV1AppConnection::class;
  protected $appConnectionDataType = '';
  
  public $recentMigVms;

  
  public function setAppConnection(GoogleCloudBeyondcorpAppconnectionsV1AppConnection $appConnection)
  {
    $this->appConnection = $appConnection;
  }
  
  public function getAppConnection()
  {
    return $this->appConnection;
  }
  
  public function setRecentMigVms($recentMigVms)
  {
    $this->recentMigVms = $recentMigVms;
  }
  
  public function getRecentMigVms()
  {
    return $this->recentMigVms;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectionsV1ResolveAppConnectionsResponseAppConnectionDetails::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectionsV1ResolveAppConnectionsResponseAppConnectionDetails');
