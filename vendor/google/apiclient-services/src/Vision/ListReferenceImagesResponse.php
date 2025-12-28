<?php


namespace Google\Service\Vision;

class ListReferenceImagesResponse extends \Google\Collection
{
  protected $collection_key = 'referenceImages';
  
  public $nextPageToken;
  
  public $pageSize;
  protected $referenceImagesType = ReferenceImage::class;
  protected $referenceImagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setReferenceImages($referenceImages)
  {
    $this->referenceImages = $referenceImages;
  }
  
  public function getReferenceImages()
  {
    return $this->referenceImages;
  }
}


class_alias(ListReferenceImagesResponse::class, 'Google_Service_Vision_ListReferenceImagesResponse');
