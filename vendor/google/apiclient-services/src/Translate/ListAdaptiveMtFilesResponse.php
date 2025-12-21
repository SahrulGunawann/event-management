<?php


namespace Google\Service\Translate;

class ListAdaptiveMtFilesResponse extends \Google\Collection
{
  protected $collection_key = 'adaptiveMtFiles';
  protected $adaptiveMtFilesType = AdaptiveMtFile::class;
  protected $adaptiveMtFilesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdaptiveMtFiles($adaptiveMtFiles)
  {
    $this->adaptiveMtFiles = $adaptiveMtFiles;
  }
  
  public function getAdaptiveMtFiles()
  {
    return $this->adaptiveMtFiles;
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


class_alias(ListAdaptiveMtFilesResponse::class, 'Google_Service_Translate_ListAdaptiveMtFilesResponse');
