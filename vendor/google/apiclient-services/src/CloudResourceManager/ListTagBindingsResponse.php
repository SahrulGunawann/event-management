<?php


namespace Google\Service\CloudResourceManager;

class ListTagBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'tagBindings';
  
  public $nextPageToken;
  protected $tagBindingsType = TagBinding::class;
  protected $tagBindingsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTagBindings($tagBindings)
  {
    $this->tagBindings = $tagBindings;
  }
  
  public function getTagBindings()
  {
    return $this->tagBindings;
  }
}


class_alias(ListTagBindingsResponse::class, 'Google_Service_CloudResourceManager_ListTagBindingsResponse');
