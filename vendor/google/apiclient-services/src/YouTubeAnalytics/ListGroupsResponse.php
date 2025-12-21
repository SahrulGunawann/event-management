<?php


namespace Google\Service\YouTubeAnalytics;

class ListGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $etag;
  protected $itemsType = Group::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(ListGroupsResponse::class, 'Google_Service_YouTubeAnalytics_ListGroupsResponse');
