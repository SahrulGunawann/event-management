<?php


namespace Google\Service\CloudAsset;

class UpdateFeedRequest extends \Google\Model
{
  protected $feedType = Feed::class;
  protected $feedDataType = '';
  
  public $updateMask;

  
  public function setFeed(Feed $feed)
  {
    $this->feed = $feed;
  }
  
  public function getFeed()
  {
    return $this->feed;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateFeedRequest::class, 'Google_Service_CloudAsset_UpdateFeedRequest');
