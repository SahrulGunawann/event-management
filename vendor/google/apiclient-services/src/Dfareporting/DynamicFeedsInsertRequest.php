<?php


namespace Google\Service\Dfareporting;

class DynamicFeedsInsertRequest extends \Google\Model
{
  protected $dynamicFeedType = DynamicFeed::class;
  protected $dynamicFeedDataType = '';
  
  public $dynamicProfileId;

  
  public function setDynamicFeed(DynamicFeed $dynamicFeed)
  {
    $this->dynamicFeed = $dynamicFeed;
  }
  
  public function getDynamicFeed()
  {
    return $this->dynamicFeed;
  }
  
  public function setDynamicProfileId($dynamicProfileId)
  {
    $this->dynamicProfileId = $dynamicProfileId;
  }
  
  public function getDynamicProfileId()
  {
    return $this->dynamicProfileId;
  }
}


class_alias(DynamicFeedsInsertRequest::class, 'Google_Service_Dfareporting_DynamicFeedsInsertRequest');
