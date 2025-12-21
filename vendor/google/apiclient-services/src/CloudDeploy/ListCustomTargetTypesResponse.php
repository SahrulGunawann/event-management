<?php


namespace Google\Service\CloudDeploy;

class ListCustomTargetTypesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $customTargetTypesType = CustomTargetType::class;
  protected $customTargetTypesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCustomTargetTypes($customTargetTypes)
  {
    $this->customTargetTypes = $customTargetTypes;
  }
  
  public function getCustomTargetTypes()
  {
    return $this->customTargetTypes;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListCustomTargetTypesResponse::class, 'Google_Service_CloudDeploy_ListCustomTargetTypesResponse');
