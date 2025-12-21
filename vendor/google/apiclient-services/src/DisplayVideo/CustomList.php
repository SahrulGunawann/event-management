<?php


namespace Google\Service\DisplayVideo;

class CustomList extends \Google\Model
{
  
  public $customListId;
  
  public $displayName;
  
  public $name;

  
  public function setCustomListId($customListId)
  {
    $this->customListId = $customListId;
  }
  
  public function getCustomListId()
  {
    return $this->customListId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CustomList::class, 'Google_Service_DisplayVideo_CustomList');
