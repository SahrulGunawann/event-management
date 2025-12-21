<?php


namespace Google\Service\CloudResourceManager;

class ListTagValuesResponse extends \Google\Collection
{
  protected $collection_key = 'tagValues';
  
  public $nextPageToken;
  protected $tagValuesType = TagValue::class;
  protected $tagValuesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTagValues($tagValues)
  {
    $this->tagValues = $tagValues;
  }
  
  public function getTagValues()
  {
    return $this->tagValues;
  }
}


class_alias(ListTagValuesResponse::class, 'Google_Service_CloudResourceManager_ListTagValuesResponse');
