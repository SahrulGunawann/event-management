<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteUserId extends \Google\Model
{
  
  public $actingUserId;
  
  public $id;
  protected $originAppIdType = AppsDynamiteAppId::class;
  protected $originAppIdDataType = '';
  
  public $type;

  
  public function setActingUserId($actingUserId)
  {
    $this->actingUserId = $actingUserId;
  }
  
  public function getActingUserId()
  {
    return $this->actingUserId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setOriginAppId(AppsDynamiteAppId $originAppId)
  {
    $this->originAppId = $originAppId;
  }
  
  public function getOriginAppId()
  {
    return $this->originAppId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AppsDynamiteUserId::class, 'Google_Service_CloudSearch_AppsDynamiteUserId');
