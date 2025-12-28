<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1AuthorizedView extends \Google\Model
{
  
  public $conversationFilter;
  
  public $createTime;
  
  public $displayName;
  
  public $name;
  
  public $updateTime;

  
  public function setConversationFilter($conversationFilter)
  {
    $this->conversationFilter = $conversationFilter;
  }
  
  public function getConversationFilter()
  {
    return $this->conversationFilter;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1AuthorizedView::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1AuthorizedView');
