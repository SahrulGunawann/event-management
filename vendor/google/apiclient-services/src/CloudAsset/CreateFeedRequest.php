<?php


namespace Google\Service\CloudAsset;

class CreateFeedRequest extends \Google\Model
{
  protected $feedType = Feed::class;
  protected $feedDataType = '';
  
  public $feedId;

  
  public function setFeed(Feed $feed)
  {
    $this->feed = $feed;
  }
  
  public function getFeed()
  {
    return $this->feed;
  }
  
  public function setFeedId($feedId)
  {
    $this->feedId = $feedId;
  }
  
  public function getFeedId()
  {
    return $this->feedId;
  }
}


class_alias(CreateFeedRequest::class, 'Google_Service_CloudAsset_CreateFeedRequest');
