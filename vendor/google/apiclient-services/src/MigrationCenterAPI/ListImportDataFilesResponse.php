<?php


namespace Google\Service\MigrationCenterAPI;

class ListImportDataFilesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $importDataFilesType = ImportDataFile::class;
  protected $importDataFilesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setImportDataFiles($importDataFiles)
  {
    $this->importDataFiles = $importDataFiles;
  }
  
  public function getImportDataFiles()
  {
    return $this->importDataFiles;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListImportDataFilesResponse::class, 'Google_Service_MigrationCenterAPI_ListImportDataFilesResponse');
