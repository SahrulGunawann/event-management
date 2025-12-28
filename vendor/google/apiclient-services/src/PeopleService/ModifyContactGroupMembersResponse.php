<?php


namespace Google\Service\PeopleService;

class ModifyContactGroupMembersResponse extends \Google\Collection
{
  protected $collection_key = 'notFoundResourceNames';
  
  public $canNotRemoveLastContactGroupResourceNames;
  
  public $notFoundResourceNames;

  
  public function setCanNotRemoveLastContactGroupResourceNames($canNotRemoveLastContactGroupResourceNames)
  {
    $this->canNotRemoveLastContactGroupResourceNames = $canNotRemoveLastContactGroupResourceNames;
  }
  
  public function getCanNotRemoveLastContactGroupResourceNames()
  {
    return $this->canNotRemoveLastContactGroupResourceNames;
  }
  
  public function setNotFoundResourceNames($notFoundResourceNames)
  {
    $this->notFoundResourceNames = $notFoundResourceNames;
  }
  
  public function getNotFoundResourceNames()
  {
    return $this->notFoundResourceNames;
  }
}


class_alias(ModifyContactGroupMembersResponse::class, 'Google_Service_PeopleService_ModifyContactGroupMembersResponse');
