<?php


namespace Google\Service\TagManager;

class ListContainersResponse extends \Google\Collection
{
  protected $collection_key = 'container';
  protected $containerType = Container::class;
  protected $containerDataType = 'array';
  
  public $nextPageToken;

  
  public function setContainer($container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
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


class_alias(ListContainersResponse::class, 'Google_Service_TagManager_ListContainersResponse');
