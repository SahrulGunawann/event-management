<?php


namespace Google\Service\PeopleService;

class ProfileMetadata extends \Google\Collection
{
  
  public const OBJECT_TYPE_OBJECT_TYPE_UNSPECIFIED = 'OBJECT_TYPE_UNSPECIFIED';
  
  public const OBJECT_TYPE_PERSON = 'PERSON';
  
  public const OBJECT_TYPE_PAGE = 'PAGE';
  protected $collection_key = 'userTypes';
  
  public $objectType;
  
  public $userTypes;

  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
  
  public function setUserTypes($userTypes)
  {
    $this->userTypes = $userTypes;
  }
  
  public function getUserTypes()
  {
    return $this->userTypes;
  }
}


class_alias(ProfileMetadata::class, 'Google_Service_PeopleService_ProfileMetadata');
