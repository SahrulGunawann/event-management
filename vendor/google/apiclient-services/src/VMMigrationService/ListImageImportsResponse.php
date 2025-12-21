<?php


namespace Google\Service\VMMigrationService;

class ListImageImportsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $imageImportsType = ImageImport::class;
  protected $imageImportsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setImageImports($imageImports)
  {
    $this->imageImports = $imageImports;
  }
  
  public function getImageImports()
  {
    return $this->imageImports;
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


class_alias(ListImageImportsResponse::class, 'Google_Service_VMMigrationService_ListImageImportsResponse');
