<?php


namespace Google\Service\DisplayVideo;

class ParentEntityFilter extends \Google\Collection
{
  
  public const FILTER_TYPE_FILTER_TYPE_UNSPECIFIED = 'FILTER_TYPE_UNSPECIFIED';
  
  public const FILTER_TYPE_FILTER_TYPE_NONE = 'FILTER_TYPE_NONE';
  
  public const FILTER_TYPE_FILTER_TYPE_ADVERTISER_ID = 'FILTER_TYPE_ADVERTISER_ID';
  
  public const FILTER_TYPE_FILTER_TYPE_CAMPAIGN_ID = 'FILTER_TYPE_CAMPAIGN_ID';
  
  public const FILTER_TYPE_FILTER_TYPE_MEDIA_PRODUCT_ID = 'FILTER_TYPE_MEDIA_PRODUCT_ID';
  
  public const FILTER_TYPE_FILTER_TYPE_INSERTION_ORDER_ID = 'FILTER_TYPE_INSERTION_ORDER_ID';
  
  public const FILTER_TYPE_FILTER_TYPE_LINE_ITEM_ID = 'FILTER_TYPE_LINE_ITEM_ID';
  protected $collection_key = 'filterIds';
  
  public $fileType;
  
  public $filterIds;
  
  public $filterType;

  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
  
  public function setFilterIds($filterIds)
  {
    $this->filterIds = $filterIds;
  }
  
  public function getFilterIds()
  {
    return $this->filterIds;
  }
  
  public function setFilterType($filterType)
  {
    $this->filterType = $filterType;
  }
  
  public function getFilterType()
  {
    return $this->filterType;
  }
}


class_alias(ParentEntityFilter::class, 'Google_Service_DisplayVideo_ParentEntityFilter');
