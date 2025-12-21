<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2Endpoint extends \Google\Model
{
  
  public $endpointUri;
  
  public $region;

  
  public function setEndpointUri($endpointUri)
  {
    $this->endpointUri = $endpointUri;
  }
  
  public function getEndpointUri()
  {
    return $this->endpointUri;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(GoogleCloudMetastoreV2Endpoint::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2Endpoint');
