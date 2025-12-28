<?php


namespace Google\Service\CloudSearch;

class SquareProto extends \Google\Model
{
  
  public $memberType;
  
  public $squareId;

  
  public function setMemberType($memberType)
  {
    $this->memberType = $memberType;
  }
  
  public function getMemberType()
  {
    return $this->memberType;
  }
  
  public function setSquareId($squareId)
  {
    $this->squareId = $squareId;
  }
  
  public function getSquareId()
  {
    return $this->squareId;
  }
}


class_alias(SquareProto::class, 'Google_Service_CloudSearch_SquareProto');
