<?php


namespace Google\Service\YouTube;

class ActivityContentDetailsLike extends \Google\Model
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


class_alias(ActivityContentDetailsLike::class, 'Google_Service_YouTube_ActivityContentDetailsLike');
