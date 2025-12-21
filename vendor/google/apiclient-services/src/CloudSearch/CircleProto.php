<?php


namespace Google\Service\CloudSearch;

class CircleProto extends \Google\Model
{
  
  public $circleId;
  
  public $ownerGaiaId;
  
  public $requiredConsistencyTimestampUsec;

  
  public function setCircleId($circleId)
  {
    $this->circleId = $circleId;
  }
  
  public function getCircleId()
  {
    return $this->circleId;
  }
  
  public function setOwnerGaiaId($ownerGaiaId)
  {
    $this->ownerGaiaId = $ownerGaiaId;
  }
  
  public function getOwnerGaiaId()
  {
    return $this->ownerGaiaId;
  }
  
  public function setRequiredConsistencyTimestampUsec($requiredConsistencyTimestampUsec)
  {
    $this->requiredConsistencyTimestampUsec = $requiredConsistencyTimestampUsec;
  }
  
  public function getRequiredConsistencyTimestampUsec()
  {
    return $this->requiredConsistencyTimestampUsec;
  }
}


class_alias(CircleProto::class, 'Google_Service_CloudSearch_CircleProto');
