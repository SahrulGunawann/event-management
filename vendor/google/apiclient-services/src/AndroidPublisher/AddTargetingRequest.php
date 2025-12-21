<?php


namespace Google\Service\AndroidPublisher;

class AddTargetingRequest extends \Google\Model
{
  protected $targetingUpdateType = TargetingUpdate::class;
  protected $targetingUpdateDataType = '';

  
  public function setTargetingUpdate(TargetingUpdate $targetingUpdate)
  {
    $this->targetingUpdate = $targetingUpdate;
  }
  
  public function getTargetingUpdate()
  {
    return $this->targetingUpdate;
  }
}


class_alias(AddTargetingRequest::class, 'Google_Service_AndroidPublisher_AddTargetingRequest');
