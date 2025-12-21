<?php


namespace Google\Service\CloudSearch;

class MessageAdded extends \Google\Collection
{
  protected $collection_key = 'syncIds';
  
  public $attributeIds;
  
  public $labelIds;
  protected $messageKeyType = MultiKey::class;
  protected $messageKeyDataType = '';
  
  public $syncIds;

  
  public function setAttributeIds($attributeIds)
  {
    $this->attributeIds = $attributeIds;
  }
  
  public function getAttributeIds()
  {
    return $this->attributeIds;
  }
  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setMessageKey(MultiKey $messageKey)
  {
    $this->messageKey = $messageKey;
  }
  
  public function getMessageKey()
  {
    return $this->messageKey;
  }
  
  public function setSyncIds($syncIds)
  {
    $this->syncIds = $syncIds;
  }
  
  public function getSyncIds()
  {
    return $this->syncIds;
  }
}


class_alias(MessageAdded::class, 'Google_Service_CloudSearch_MessageAdded');
