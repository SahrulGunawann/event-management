<?php


namespace Google\Service\Dfareporting;

class ContentCategoriesListResponse extends \Google\Collection
{
  protected $collection_key = 'contentCategories';
  protected $contentCategoriesType = ContentCategory::class;
  protected $contentCategoriesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setContentCategories($contentCategories)
  {
    $this->contentCategories = $contentCategories;
  }
  
  public function getContentCategories()
  {
    return $this->contentCategories;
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


class_alias(ContentCategoriesListResponse::class, 'Google_Service_Dfareporting_ContentCategoriesListResponse');
