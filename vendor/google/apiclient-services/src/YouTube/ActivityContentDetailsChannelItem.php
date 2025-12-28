<?php


namespace Google\Service\YouTube;

class ActivityContentDetailsChannelItem extends \Google\Model
{
  protected $resourceIdType = ResourceId::class;
  protected $resourceIdDataType = '';

  
  public function setResourceId(ResourceId $resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
  }
}


class_alias(ActivityContentDetailsChannelItem::class, 'Google_Service_YouTube_ActivityContentDetailsChannelItem');
