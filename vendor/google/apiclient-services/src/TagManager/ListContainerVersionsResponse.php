<?php


namespace Google\Service\TagManager;

class ListContainerVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'containerVersionHeader';
  protected $containerVersionHeaderType = ContainerVersionHeader::class;
  protected $containerVersionHeaderDataType = 'array';
  
  public $nextPageToken;

  
  public function setContainerVersionHeader($containerVersionHeader)
  {
    $this->containerVersionHeader = $containerVersionHeader;
  }
  
  public function getContainerVersionHeader()
  {
    return $this->containerVersionHeader;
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


class_alias(ListContainerVersionsResponse::class, 'Google_Service_TagManager_ListContainerVersionsResponse');
