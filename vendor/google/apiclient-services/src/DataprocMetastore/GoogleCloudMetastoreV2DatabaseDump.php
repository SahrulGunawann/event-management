<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2DatabaseDump extends \Google\Model
{
  
  public $gcsUri;
  
  public $type;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudMetastoreV2DatabaseDump::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2DatabaseDump');
