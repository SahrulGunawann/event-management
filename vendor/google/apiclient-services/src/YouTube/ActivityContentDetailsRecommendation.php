<?php


namespace Google\Service\YouTube;

class ActivityContentDetailsRecommendation extends \Google\Model
{
  public const REASON_reasonUnspecified = 'reasonUnspecified';
  public const REASON_videoFavorited = 'videoFavorited';
  public const REASON_videoLiked = 'videoLiked';
  public const REASON_videoWatched = 'videoWatched';
  
  public $reason;
  protected $resourceIdType = ResourceId::class;
  protected $resourceIdDataType = '';
  protected $seedResourceIdType = ResourceId::class;
  protected $seedResourceIdDataType = '';

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setResourceId(ResourceId $resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
  }
  
  public function setSeedResourceId(ResourceId $seedResourceId)
  {
    $this->seedResourceId = $seedResourceId;
  }
  
  public function getSeedResourceId()
  {
    return $this->seedResourceId;
  }
}


class_alias(ActivityContentDetailsRecommendation::class, 'Google_Service_YouTube_ActivityContentDetailsRecommendation');
