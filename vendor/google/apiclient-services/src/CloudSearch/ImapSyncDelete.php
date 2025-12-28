<?php


namespace Google\Service\CloudSearch;

class ImapSyncDelete extends \Google\Model
{
  protected $mappingsType = FolderAttribute::class;
  protected $mappingsDataType = '';
  
  public $msgId;

  
  public function setMappings(FolderAttribute $mappings)
  {
    $this->mappings = $mappings;
  }
  
  public function getMappings()
  {
    return $this->mappings;
  }
  
  public function setMsgId($msgId)
  {
    $this->msgId = $msgId;
  }
  
  public function getMsgId()
  {
    return $this->msgId;
  }
}


class_alias(ImapSyncDelete::class, 'Google_Service_CloudSearch_ImapSyncDelete');
