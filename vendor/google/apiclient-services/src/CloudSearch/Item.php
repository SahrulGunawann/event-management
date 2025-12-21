<?php


namespace Google\Service\CloudSearch;

class Item extends \Google\Model
{
  public const ITEM_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ITEM_TYPE_CONTENT_ITEM = 'CONTENT_ITEM';
  
  public const ITEM_TYPE_CONTAINER_ITEM = 'CONTAINER_ITEM';
  
  public const ITEM_TYPE_VIRTUAL_CONTAINER_ITEM = 'VIRTUAL_CONTAINER_ITEM';
  protected $aclType = ItemAcl::class;
  protected $aclDataType = '';
  protected $contentType = ItemContent::class;
  protected $contentDataType = '';
  
  public $itemType;
  protected $metadataType = ItemMetadata::class;
  protected $metadataDataType = '';
  
  public $name;
  
  public $payload;
  
  public $queue;
  protected $statusType = ItemStatus::class;
  protected $statusDataType = '';
  protected $structuredDataType = ItemStructuredData::class;
  protected $structuredDataDataType = '';
  
  public $version;

  
  public function setAcl(ItemAcl $acl)
  {
    $this->acl = $acl;
  }
  
  public function getAcl()
  {
    return $this->acl;
  }
  
  public function setContent(ItemContent $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setItemType($itemType)
  {
    $this->itemType = $itemType;
  }
  
  public function getItemType()
  {
    return $this->itemType;
  }
  
  public function setMetadata(ItemMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setQueue($queue)
  {
    $this->queue = $queue;
  }
  
  public function getQueue()
  {
    return $this->queue;
  }
  
  public function setStatus(ItemStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStructuredData(ItemStructuredData $structuredData)
  {
    $this->structuredData = $structuredData;
  }
  
  public function getStructuredData()
  {
    return $this->structuredData;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Item::class, 'Google_Service_CloudSearch_Item');
