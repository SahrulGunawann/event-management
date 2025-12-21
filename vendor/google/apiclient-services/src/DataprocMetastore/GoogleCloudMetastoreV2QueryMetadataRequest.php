<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2QueryMetadataRequest extends \Google\Model
{
  
  public $query;

  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(GoogleCloudMetastoreV2QueryMetadataRequest::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2QueryMetadataRequest');
