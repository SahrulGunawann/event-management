<?php


namespace Google\Service\Speech;

class ListCustomClassesResponse extends \Google\Collection
{
  protected $collection_key = 'customClasses';
  protected $customClassesType = CustomClass::class;
  protected $customClassesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomClasses($customClasses)
  {
    $this->customClasses = $customClasses;
  }
  
  public function getCustomClasses()
  {
    return $this->customClasses;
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


class_alias(ListCustomClassesResponse::class, 'Google_Service_Speech_ListCustomClassesResponse');
