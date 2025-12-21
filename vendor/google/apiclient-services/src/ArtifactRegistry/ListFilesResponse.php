<?php


namespace Google\Service\ArtifactRegistry;

class ListFilesResponse extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $filesType = GoogleDevtoolsArtifactregistryV1File::class;
  protected $filesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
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


class_alias(ListFilesResponse::class, 'Google_Service_ArtifactRegistry_ListFilesResponse');
