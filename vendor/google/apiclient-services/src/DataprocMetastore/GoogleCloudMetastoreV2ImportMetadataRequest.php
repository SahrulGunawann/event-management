<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2ImportMetadataRequest extends \Google\Model
{
  protected $databaseDumpType = GoogleCloudMetastoreV2DatabaseDump::class;
  protected $databaseDumpDataType = '';
  
  public $description;
  
  public $requestId;

  
  public function setDatabaseDump(GoogleCloudMetastoreV2DatabaseDump $databaseDump)
  {
    $this->databaseDump = $databaseDump;
  }
  
  public function getDatabaseDump()
  {
    return $this->databaseDump;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleCloudMetastoreV2ImportMetadataRequest::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2ImportMetadataRequest');
