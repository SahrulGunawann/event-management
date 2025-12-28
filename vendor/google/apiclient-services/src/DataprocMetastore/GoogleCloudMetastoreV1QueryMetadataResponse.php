<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1QueryMetadataResponse extends \Google\Model
{
  
  public $resultManifestUri;

  
  public function setResultManifestUri($resultManifestUri)
  {
    $this->resultManifestUri = $resultManifestUri;
  }
  
  public function getResultManifestUri()
  {
    return $this->resultManifestUri;
  }
}


class_alias(GoogleCloudMetastoreV1QueryMetadataResponse::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1QueryMetadataResponse');
