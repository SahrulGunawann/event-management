<?php


namespace Google\Service\CloudSearch;

class SocialCommonAttachmentAttachment extends \Google\Model
{
  protected $embedItemType = EmbedClientItem::class;
  protected $embedItemDataType = '';
  
  public $id;

  
  public function setEmbedItem(EmbedClientItem $embedItem)
  {
    $this->embedItem = $embedItem;
  }
  
  public function getEmbedItem()
  {
    return $this->embedItem;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(SocialCommonAttachmentAttachment::class, 'Google_Service_CloudSearch_SocialCommonAttachmentAttachment');
