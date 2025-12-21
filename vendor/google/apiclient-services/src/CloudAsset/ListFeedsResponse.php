<?php


namespace Google\Service\CloudAsset;

class ListFeedsResponse extends \Google\Collection
{
  protected $collection_key = 'feeds';
  protected $feedsType = Feed::class;
  protected $feedsDataType = 'array';

  
  public function setFeeds($feeds)
  {
    $this->feeds = $feeds;
  }
  
  public function getFeeds()
  {
    return $this->feeds;
  }
}


class_alias(ListFeedsResponse::class, 'Google_Service_CloudAsset_ListFeedsResponse');
