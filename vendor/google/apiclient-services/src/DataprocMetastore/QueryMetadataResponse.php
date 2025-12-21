<?php


namespace Google\Service\DataprocMetastore;

class QueryMetadataResponse extends \Google\Model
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


class_alias(QueryMetadataResponse::class, 'Google_Service_DataprocMetastore_QueryMetadataResponse');
