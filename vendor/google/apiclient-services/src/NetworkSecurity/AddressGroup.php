<?php


namespace Google\Service\NetworkSecurity;

class AddressGroup extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_IPV4 = 'IPV4';
  
  public const TYPE_IPV6 = 'IPV6';
  protected $collection_key = 'purpose';
  
  public $capacity;
  
  public $createTime;
  
  public $description;
  
  public $items;
  
  public $labels;
  
  public $name;
  
  public $purpose;
  
  public $selfLink;
  
  public $type;
  
  public $updateTime;

  
  public function setCapacity($capacity)
  {
    $this->capacity = $capacity;
  }
  
  public function getCapacity()
  {
    return $this->capacity;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(AddressGroup::class, 'Google_Service_NetworkSecurity_AddressGroup');
