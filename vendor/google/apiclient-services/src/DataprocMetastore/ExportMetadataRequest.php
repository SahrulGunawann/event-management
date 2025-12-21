<?php


namespace Google\Service\DataprocMetastore;

class ExportMetadataRequest extends \Google\Model
{
  
  public $databaseDumpType;
  
  public $destinationGcsFolder;
  
  public $requestId;

  
  public function setDatabaseDumpType($databaseDumpType)
  {
    $this->databaseDumpType = $databaseDumpType;
  }
  
  public function getDatabaseDumpType()
  {
    return $this->databaseDumpType;
  }
  
  public function setDestinationGcsFolder($destinationGcsFolder)
  {
    $this->destinationGcsFolder = $destinationGcsFolder;
  }
  
  public function getDestinationGcsFolder()
  {
    return $this->destinationGcsFolder;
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


class_alias(ExportMetadataRequest::class, 'Google_Service_DataprocMetastore_ExportMetadataRequest');
