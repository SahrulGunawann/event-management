<?php


namespace Google\Service\PeopleService;

class ModifyContactGroupMembersRequest extends \Google\Collection
{
  protected $collection_key = 'resourceNamesToRemove';
  
  public $resourceNamesToAdd;
  
  public $resourceNamesToRemove;

  
  public function setResourceNamesToAdd($resourceNamesToAdd)
  {
    $this->resourceNamesToAdd = $resourceNamesToAdd;
  }
  
  public function getResourceNamesToAdd()
  {
    return $this->resourceNamesToAdd;
  }
  
  public function setResourceNamesToRemove($resourceNamesToRemove)
  {
    $this->resourceNamesToRemove = $resourceNamesToRemove;
  }
  
  public function getResourceNamesToRemove()
  {
    return $this->resourceNamesToRemove;
  }
}


class_alias(ModifyContactGroupMembersRequest::class, 'Google_Service_PeopleService_ModifyContactGroupMembersRequest');
