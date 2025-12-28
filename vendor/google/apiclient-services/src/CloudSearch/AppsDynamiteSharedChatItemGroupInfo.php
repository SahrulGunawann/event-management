<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedChatItemGroupInfo extends \Google\Model
{
  
  public $attributeCheckerGroupType;
  
  public $groupName;
  
  public $groupReadTimeUsec;
  
  public $inlineThreadingEnabled;

  
  public function setAttributeCheckerGroupType($attributeCheckerGroupType)
  {
    $this->attributeCheckerGroupType = $attributeCheckerGroupType;
  }
  
  public function getAttributeCheckerGroupType()
  {
    return $this->attributeCheckerGroupType;
  }
  
  public function setGroupName($groupName)
  {
    $this->groupName = $groupName;
  }
  
  public function getGroupName()
  {
    return $this->groupName;
  }
  
  public function setGroupReadTimeUsec($groupReadTimeUsec)
  {
    $this->groupReadTimeUsec = $groupReadTimeUsec;
  }
  
  public function getGroupReadTimeUsec()
  {
    return $this->groupReadTimeUsec;
  }
  
  public function setInlineThreadingEnabled($inlineThreadingEnabled)
  {
    $this->inlineThreadingEnabled = $inlineThreadingEnabled;
  }
  
  public function getInlineThreadingEnabled()
  {
    return $this->inlineThreadingEnabled;
  }
}


class_alias(AppsDynamiteSharedChatItemGroupInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedChatItemGroupInfo');
